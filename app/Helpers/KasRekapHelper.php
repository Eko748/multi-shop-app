<?php

namespace App\Helpers;

use App\Models\JenisBarang;
use App\Models\Kas;
use App\Models\KasSaldoHistory;
use App\Models\KasTransaksi;
use App\Models\LabaRugi;
use App\Models\LabaRugiTahunan;
use App\Models\Toko;
use App\Models\TransaksiKasirDetail;
use App\Models\TransaksiKasirHarian;
use App\Services\KasService;
use Carbon\Carbon;

class KasRekapHelper
{
    public static function syncKasFromKasir(
        int $toko_id,
        int $jenis_barang_id,
        int $kas_id,
        string $tanggal,
        float $pendapatan,
        float $beban,
        TransaksiKasirHarian $sumber
    ): void {

        $kas = Kas::find($kas_id);
        if (! $kas) {
            throw new \Exception('Kas tidak ditemukan.');
        }

        $today = Carbon::parse($tanggal);
        $tahunNow = $today->year;
        $bulanNow = $today->month;

        // Nama jenis barang
        $jenisNama = $jenis_barang_id == 0
            ? 'Dompet Digital'
            : (JenisBarang::find($jenis_barang_id)?->nama_jenis_barang ?? '-');

        // Ambil KasTransaksi per hari & per TransaksiKasirHarian
        $transaksi = KasTransaksi::firstOrNew([
            'kas_id' => $kas->id,
            'sumber_type' => TransaksiKasirHarian::class,
            'sumber_id' => $sumber->id,
        ]);

        // Hitung selisih lama vs baru
        $oldNominal = $transaksi->exists ? $transaksi->total_nominal : 0;

        // Update atribut transaksi
        $transaksi->tipe = 'in';
        $transaksi->kode_transaksi = $transaksi->kode_transaksi ?? 'KS-'.time().rand(100, 999);
        $transaksi->total_nominal = $sumber->total_nominal;
        $transaksi->kategori = 'Pendapatan Umum';
        $transaksi->keterangan = "Kas {$jenisNama}";
        $transaksi->item = 'kecil';

        // =========================================================================
        // UPDATE TANGGAL & JAM:
        // 1. Jika penambahan nominal (POST transaksi baru), selalu timpa dengan jam saat ini (NOW).
        // 2. Jika pengurangan nominal (DELETE transaksi), pertahankan tanggal/jam transaksi terakhir.
        // =========================================================================
        $isPostingBaru = $pendapatan > 0;

        if (! $transaksi->exists || $isPostingBaru) {
            if (Carbon::parse($tanggal)->isToday()) {
                // Transaksi hari ini -> gunakan jam saat ini
                $transaksi->tanggal = Carbon::now()->toDateTimeString();
            } else {
                // Transaksi tanggal lalu (backdate) -> pertahankan tanggalnya tetapi set jam ke waktu saat ini
                $transaksi->tanggal = Carbon::parse($tanggal)->setTimeFrom(Carbon::now())->toDateTimeString();
            }
        }

        $transaksi->save();

        // Update saldo kas pakai selisih aktual (atau delta pendapatan saat rollback)
        $selisih = $pendapatan < 0 ? $pendapatan : ($sumber->total_nominal - $oldNominal);
        $kas->saldo += $selisih;
        $kas->save();

        // History Bulanan
        $historyNow = KasSaldoHistory::where([
            'kas_id' => $kas->id,
            'tahun' => $tahunNow,
            'bulan' => $bulanNow,
        ])->first();

        if (! $historyNow) {
            $lastHistory = KasSaldoHistory::where('kas_id', $kas->id)
                ->where(function ($q) use ($tahunNow, $bulanNow) {
                    $q->where('tahun', '<', $tahunNow)
                        ->orWhere(function ($sub) use ($tahunNow, $bulanNow) {
                            $sub->where('tahun', $tahunNow)
                                ->where('bulan', '<', $bulanNow);
                        });
                })
                ->orderByDesc('tahun')
                ->orderByDesc('bulan')
                ->orderByDesc('id')
                ->first();

            $saldoAwal = $lastHistory ? $lastHistory->saldo_akhir : 0;

            $historyNow = KasSaldoHistory::create([
                'kas_id' => $kas->id,
                'tahun' => $tahunNow,
                'bulan' => $bulanNow,
                'saldo_awal' => $saldoAwal,
                'saldo_akhir' => $kas->saldo,
            ]);
        } else {
            $historyNow->saldo_akhir = $kas->saldo;
            $historyNow->save();
        }

        // Laba Rugi
        $labaRugi = LabaRugi::firstOrCreate([
            'toko_id' => $toko_id,
            'tahun' => $tahunNow,
            'bulan' => $bulanNow,
        ]);
        $labaRugi->increment('pendapatan', $pendapatan);
        $labaRugi->increment('beban', $beban);
        $labaRugi->update(['laba_bersih' => $labaRugi->pendapatan - $labaRugi->beban]);

        $labaRugiTahunan = LabaRugiTahunan::firstOrCreate([
            'toko_id' => $toko_id,
            'tahun' => $tahunNow,
        ]);
        $labaRugiTahunan->increment('pendapatan', $pendapatan);
        $labaRugiTahunan->increment('beban', $beban);
        $labaRugiTahunan->update(['laba_bersih' => $labaRugiTahunan->pendapatan - $labaRugiTahunan->beban]);
    }

    public static function syncKasFromKasirDelete(
        int $toko_id,
        int $jenis_barang_id,
        int $kas_id,
        string $tanggal,
        float $totalJual,
        float $totalBeli,
        mixed $header
    ): void {
        $kas = Kas::find($kas_id);
        if (! $kas) {
            throw new \Exception('Kas tidak ditemukan.');
        }

        // Tanggal Eksekusi Void / Pembatalan saat ini
        $today = Carbon::parse($tanggal);
        $tahunNow = $today->year;
        $bulanNow = $today->month;

        // Tanggal Transaksi Asal (Header)
        $tanggalTrx = Carbon::parse($header->created_at ?? $header->tanggal);

        // Cek apakah transaksi berasal dari bulan/tahun yang lalu dibanding tanggal pembatalan
        $isBulanLalu = $tanggalTrx->format('Y-m') < $today->format('Y-m');

        // Tentukan Kategori Kas & HPP berdasarkan tanggal transaksi
        $kategoriVoid = $isBulanLalu
            ? 'Pembatalan Transaksi Bulan Lalu'
            : 'Pembatalan Transaksi';

        $kategoriHppVoid = $isBulanLalu
            ? 'HPP Pembatalan Transaksi Bulan Lalu'
            : 'HPP Pembatalan Transaksi';

        $jenisNama = $jenis_barang_id == 0
            ? 'Dompet Digital'
            : (JenisBarang::find($jenis_barang_id)?->nama_jenis_barang ?? '-');

        // =========================================================================
        // 1. PENCATATAN PEMBATALAN TRANSAKSI (HARGA JUAL / RETUR OMZET)
        // =========================================================================
        KasTransaksi::create([
            'kas_id' => $kas->id,
            'sumber_type' => get_class($header),
            'sumber_id' => $header->id,
            'tipe' => 'out',
            'kode_transaksi' => 'KS-VOID-'.time().rand(100, 999),
            'total_nominal' => $totalJual,
            'kategori' => $kategoriVoid, // Dynamic Kategori
            'keterangan' => "{$header->nota} ({$jenisNama})",
            'item' => $kas->tipe_kas,
            'tanggal' => $tanggal,
        ]);

        // =========================================================================
        // 2. PENCATATAN HPP PEMBATALAN TRANSAKSI (HARGA BELI / RETUR BEBAN)
        // =========================================================================
        if ($totalBeli > 0) {
            KasTransaksi::create([
                'kas_id' => $kas->id,
                'sumber_type' => get_class($header),
                'sumber_id' => $header->id,
                'tipe' => 'in',
                'kode_transaksi' => 'KS-HPPVOID-'.time().rand(100, 999),
                'total_nominal' => $totalBeli,
                'kategori' => $kategoriHppVoid, // Dynamic Kategori HPP
                'keterangan' => "{$header->nota} ({$jenisNama})",
                'item' => $kas->tipe_kas,
                'tanggal' => $tanggal,
            ]);
        }

        // =========================================================================
        // 3. UPDATE SALDO KAS DAN LAPORAN LABA RUGI
        // =========================================================================
        $kas->saldo -= $totalJual;
        $kas->save();

        // Update History Saldo Kas Bulanan
        $historyNow = KasSaldoHistory::where([
            'kas_id' => $kas->id,
            'tahun' => $tahunNow,
            'bulan' => $bulanNow,
        ])->first();

        if (! $historyNow) {
            $lastHistory = KasSaldoHistory::where('kas_id', $kas->id)
                ->where(function ($q) use ($tahunNow, $bulanNow) {
                    $q->where('tahun', '<', $tahunNow)
                        ->orWhere(function ($sub) use ($tahunNow, $bulanNow) {
                            $sub->where('tahun', $tahunNow)
                                ->where('bulan', '<', $bulanNow);
                        });
                })
                ->orderByDesc('tahun')
                ->orderByDesc('bulan')
                ->orderByDesc('id')
                ->first();

            $saldoAwal = $lastHistory ? $lastHistory->saldo_akhir : 0;

            KasSaldoHistory::create([
                'kas_id' => $kas->id,
                'tahun' => $tahunNow,
                'bulan' => $bulanNow,
                'saldo_awal' => $saldoAwal,
                'saldo_akhir' => $kas->saldo,
            ]);
        } else {
            $historyNow->saldo_akhir = $kas->saldo;
            $historyNow->save();
        }

        // Adjust Laba Rugi Bulanan (TETAP dicatat di periode berjalan/saat eksekusi void)
        $labaRugi = LabaRugi::firstOrCreate([
            'toko_id' => $toko_id,
            'tahun' => $tahunNow,
            'bulan' => $bulanNow,
        ]);
        $labaRugi->decrement('pendapatan', $totalJual);
        $labaRugi->decrement('beban', $totalBeli);
        $labaRugi->update(['laba_bersih' => $labaRugi->pendapatan - $labaRugi->beban]);

        // Adjust Laba Rugi Tahunan
        $labaRugiTahunan = LabaRugiTahunan::firstOrCreate([
            'toko_id' => $toko_id,
            'tahun' => $tahunNow,
        ]);
        $labaRugiTahunan->decrement('pendapatan', $totalJual);
        $labaRugiTahunan->decrement('beban', $totalBeli);
        $labaRugiTahunan->update(['laba_bersih' => $labaRugiTahunan->pendapatan - $labaRugiTahunan->beban]);
    }

    public static function syncKasForRekap(
        TransaksiKasirHarian $rekap,
        ?string $tanggal = null
    ): void {
        $toko = Toko::find($rekap->toko_id);

        if (! $toko) {
            throw new \Exception('Toko tidak ditemukan.');
        }

        $kas = Kas::where('toko_id', $toko->id)
            ->where('tipe_kas', 'kecil')
            ->where('jenis_barang_id', $rekap->jenis_barang_id)
            ->first();

        if (! $kas) {
            throw new \Exception(
                "Kas kecil untuk jenis_barang_id {$rekap->jenis_barang_id} belum dibuat."
            );
        }

        // Untuk kasus jenis_barang_id = 0 (Dompet Digital)
        $jenisNama = $rekap->jenis_barang_id == 0
            ? 'Dompet Digital'
            : (JenisBarang::find($rekap->jenis_barang_id)?->nama_jenis_barang ?? '-');

        KasService::kasir(
            toko_id: $toko->id,
            jenis_barang_id: $rekap->jenis_barang_id,
            tipe_kas: $kas->tipe_kas,
            total_nominal: $rekap->total_bayar,
            item: 'kecil',
            kategori: 'Pendapatan Umum',
            keterangan: "Kas {$jenisNama}",
            sumber: $rekap,
            laba: true,
            beban: $rekap->total_hpp // ⬅️ FIX INTI
        );
    }

    public static function syncKasDeleteFromKasir(
        int $toko_id,
        int $jenis_barang_id,
        int $kas_id,
        string $tanggalSekarang,
        float $nominalHapus,
        float $bebanHapus,
        TransaksiKasirDetail $sumberDetail,
        string $notaHeader
    ): void {
        $kas = Kas::find($kas_id);
        if (! $kas) {
            throw new \Exception('Kas tidak ditemukan.');
        }

        $today = Carbon::parse($tanggalSekarang);
        $tahunNow = $today->year;
        $bulanNow = $today->month;

        $jenisNama = $jenis_barang_id == 0
            ? 'Dompet Digital'
            : (JenisBarang::find($jenis_barang_id)?->nama_jenis_barang ?? '-');

        // 1. Buat Record Kas OUT khusus penghapusan/retur di HARI INI
        KasTransaksi::create([
            'kas_id' => $kas->id,
            'kode_transaksi' => 'KS-OUT-'.time().rand(100, 999),
            'tipe' => 'out',
            'total_nominal' => $nominalHapus,
            'kategori' => 'Hapus Transaksi Kasir',
            'keterangan' => "{$notaHeader} ({$jenisNama})",
            'item' => 'kecil',
            'tanggal' => $tanggalSekarang,
            'sumber_type' => TransaksiKasirDetail::class,
            'sumber_id' => $sumberDetail->id,
        ]);

        // 2. Potong Saldo Kas Riil saat ini (Bisa bernilai minus jika kas 0)
        $kas->saldo -= $nominalHapus;
        $kas->save();

        // 3. Update History Saldo Akhir BULAN INI
        $historyNow = KasSaldoHistory::where([
            'kas_id' => $kas->id,
            'tahun' => $tahunNow,
            'bulan' => $bulanNow,
        ])->first();

        if (! $historyNow) {
            $lastHistory = KasSaldoHistory::where('kas_id', $kas->id)
                ->where(function ($q) use ($tahunNow, $bulanNow) {
                    $q->where('tahun', '<', $tahunNow)
                        ->orWhere(function ($sub) use ($tahunNow, $bulanNow) {
                            $sub->where('tahun', $tahunNow)
                                ->where('bulan', '<', $bulanNow);
                        });
                })
                ->orderByDesc('tahun')
                ->orderByDesc('bulan')
                ->orderByDesc('id')
                ->first();

            $saldoAwal = $lastHistory ? $lastHistory->saldo_akhir : 0;

            $historyNow = KasSaldoHistory::create([
                'kas_id' => $kas->id,
                'tahun' => $tahunNow,
                'bulan' => $bulanNow,
                'saldo_awal' => $saldoAwal,
                'saldo_akhir' => $kas->saldo,
            ]);
        } else {
            $historyNow->saldo_akhir = $kas->saldo;
            $historyNow->save();
        }

        // 4. Update Laba Rugi Bulanan & Tahunan BULAN INI
        $labaRugi = LabaRugi::firstOrCreate([
            'toko_id' => $toko_id,
            'tahun' => $tahunNow,
            'bulan' => $bulanNow,
        ]);
        $labaRugi->decrement('pendapatan', $nominalHapus);
        $labaRugi->decrement('beban', $bebanHapus);
        $labaRugi->update(['laba_bersih' => $labaRugi->pendapatan - $labaRugi->beban]);

        $labaRugiTahunan = LabaRugiTahunan::firstOrCreate([
            'toko_id' => $toko_id,
            'tahun' => $tahunNow,
        ]);
        $labaRugiTahunan->decrement('pendapatan', $nominalHapus);
        $labaRugiTahunan->decrement('beban', $bebanHapus);
        $labaRugiTahunan->update(['laba_bersih' => $labaRugiTahunan->pendapatan - $labaRugiTahunan->beban]);
    }
}
