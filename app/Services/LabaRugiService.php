<?php

namespace App\Services;

use App\Helpers\RupiahGenerate;
use App\Models\DompetSaldo;
use App\Models\Kas;
use App\Models\KasMutasi;
use App\Models\KasTransaksi;
use App\Models\LabaRugi;
use App\Models\LabaRugiTahunan;
use App\Models\Pemasukan;
use App\Models\PembelianBarangDetailAdjustment;
use App\Models\Pengeluaran;
use App\Models\PengeluaranTipe;
use App\Models\ReturMember;
use App\Models\ReturMemberDetail;
use App\Models\ReturSupplierDetail;
use App\Models\StockBarangBermasalah;
use App\Models\Toko;
use App\Models\TransaksiKasirHarian;

class LabaRugiService
{
    public function hitungLabaRugi($month, $year, $tokoId)
    {
        return $this->hitungDetailLabaRugi($month, $year, $tokoId, true);
    }

    public function hitungLabaRugiTahunSebelumnya($year, $tokoId = null)
    {
        return (int) LabaRugiTahunan::where('tahun', '<', $year)
            ->when(! empty($tokoId) && strtolower((string) $tokoId) !== 'all', function ($query) use ($tokoId) {
                $query->where('toko_id', $tokoId);
            })
            ->sum('laba_bersih');
    }

    public function hitungLabaRugiRange($month, $year, $tokoId = null)
    {
        $results = [];

        // 1. Query Laba Rugi Dasar
        $query = LabaRugi::where('tahun', $year)
            ->where('bulan', '<=', $month)
            // Filter toko_id HANYA JIKA $tokoId tidak kosong dan bukan string 'all'
            ->when(! empty($tokoId) && strtolower((string) $tokoId) !== 'all', function ($q) use ($tokoId) {
                $q->where('toko_id', $tokoId);
            });

        $data = $query
            ->pluck('laba_bersih', 'bulan')
            ->toArray();

        // 2. Cek apakah toko saat ini adalah Parent atau Child
        $isParent = false;
        $parentKasIds = [];

        if (! empty($tokoId) && strtolower((string) $tokoId) !== 'all') {
            $toko = Toko::find($tokoId);

            // Toko dianggap PARENT jika parent_id-nya null/kosong
            if ($toko && empty($toko->parent_id)) {
                $isParent = true;
                $parentKasIds = Kas::where('toko_id', $tokoId)->pluck('id')->toArray();
            }
        }

        // 3. Loop per bulan (Januari s/d Bulan Filter)
        for ($i = 1; $i <= $month; $i++) {
            $labaBersihBawaan = $data[$i] ?? 0;
            $nettoMutasi = 0;

            // PENYESUAIAN MUTASI HANYA BERLAKU UNTUK PARENT TOKO
            if ($isParent && ! empty($parentKasIds)) {
                // Ambil mutasi riil spesifik di bulan $i dan tahun $year
                $mutasiList = KasMutasi::with(['kasAsal', 'kasTujuan'])
                    ->whereYear('tanggal', $year)
                    ->whereMonth('tanggal', $i)
                    ->where(function ($q) use ($parentKasIds) {
                        $q->whereIn('kas_asal_id', $parentKasIds)
                            ->orWhereIn('kas_tujuan_id', $parentKasIds);
                    })
                    ->get();

                foreach ($mutasiList as $m) {
                    $tokoAsalId = $m->kasAsal?->toko_id;
                    $tokoTujuanId = $m->kasTujuan?->toko_id;

                    // Hanya hitung jika transaksi antar toko (Parent <-> Child)
                    if ($tokoAsalId != $tokoTujuanId) {
                        $isMasuk = in_array($m->kas_tujuan_id, $parentKasIds);
                        $isKeluar = in_array($m->kas_asal_id, $parentKasIds);

                        if ($isMasuk) {
                            $nettoMutasi += $m->nominal; // Tambah laba Parent saat terima dari Child
                        } elseif ($isKeluar) {
                            $nettoMutasi -= $m->nominal; // Kurangi laba Parent jika kirim ke Child
                        }
                    }
                }
            }

            // Hasil akhir: Child hanya $labaBersihBawaan, Parent $labaBersihBawaan + $nettoMutasi
            $results[$i] = (int) $labaBersihBawaan + (int) $nettoMutasi;
        }

        return $results;
    }

    public function hitungDetailLabaRugi($month, $year, $tokoId = 'all', $isNeraca = false)
    {
        // 1. Tentukan rentang waktu
        $startDate = \Carbon\Carbon::createFromDate($year, $month, 1)->startOfMonth()->toDateTimeString();
        $endDate = \Carbon\Carbon::createFromDate($year, $month, 1)->endOfMonth()->toDateTimeString();
        $endOfDateOnly = \Carbon\Carbon::createFromDate($year, $month, 1)->endOfMonth()->format('Y-m-d');

        // Cek status Toko (Child, Parent, Mitra, Singkatan)
        $isChild = false;
        $isMitra = false;
        $singkatanToko = '';

        if ($tokoId !== 'all' && $tokoId !== null && $tokoId != 0) {
            $tokoObj = Toko::find($tokoId);
            if ($tokoObj) {
                $isChild = ! empty($tokoObj->parent_id);
                $isMitra = (bool) $tokoObj->mitra;
                $singkatanToko = $tokoObj->singkatan ?? '';
            }
        } else {
            $isChild = Toko::whereNotNull('parent_id')->where('parent_id', '!=', '')->exists();
        }

        // Scope Global Filter Toko untuk KasTransaksi
        $filterToko = function ($query) use ($tokoId) {
            $query->whereHas('kas', function ($q) use ($tokoId) {
                if ($tokoId !== 'all' && $tokoId !== null && $tokoId != 0) {
                    $q->where('toko_id', $tokoId);
                }
            });
        };

        // Helper Filter untuk query non-KasTransaksi
        $applyTokoDirect = function ($query, $column = 'toko_id') use ($tokoId) {
            if ($tokoId !== 'all' && $tokoId !== null && $tokoId != 0) {
                $query->where($column, $tokoId);
            }
        };

        // Helper Filter Tanggal
        $applyDateFilter = function ($query, $column) use ($isNeraca, $startDate, $endDate) {
            if ($isNeraca) {
                $query->where($column, '<=', $endDate);
            } else {
                $query->whereBetween($column, [$startDate, $endDate]);
            }
        };

        $applyDateFilterOnly = function ($query, $column) use ($isNeraca, $endOfDateOnly, $month, $year) {
            if ($isNeraca) {
                $query->where($column, '<=', $endOfDateOnly);
            } else {
                $query->whereYear($column, $year)->whereMonth($column, $month);
            }
        };

        // ============================
        // QUERY SELISIH RETUR SUPPLIER (UNTUNG / RUGI / SEIMBANG)
        // ============================
        $returSuplierQuery = ReturSupplierDetail::query()
            ->join('retur_supplier', 'retur_supplier.id', '=', 'retur_supplier_detail.retur_supplier_id')
            ->where('retur_supplier.status', 'selesai')
            ->where('retur_supplier_detail.qty_refund', '>', 0)
            ->whereNull('retur_supplier.deleted_at');

        $applyTokoDirect($returSuplierQuery, 'retur_supplier.toko_id');
        $applyDateFilter($returSuplierQuery, 'retur_supplier.verify_date');

        $selisihReturSuplier = $returSuplierQuery
            ->selectRaw("
                SUM(
                    CASE
                        WHEN retur_supplier_detail.keterangan = 'rugi' THEN -ABS(retur_supplier_detail.selisih)
                        WHEN retur_supplier_detail.keterangan = 'untung' THEN ABS(retur_supplier_detail.selisih)
                        ELSE 0
                    END
                ) as total_selisih
            ")
            ->value('total_selisih') ?? 0;

        $hppReturSuplier = 0;

        // ============================
        // PENDAPATAN
        // ============================

        $penjualanUmumRawQuery = KasTransaksi::where('tipe', 'in')
            ->where('sumber_type', TransaksiKasirHarian::class)
            ->where($filterToko);
        $applyDateFilter($penjualanUmumRawQuery, 'tanggal');
        $penjualanUmumRaw = $penjualanUmumRawQuery->sum('total_nominal');

        $lainnyaQuery = KasTransaksi::where('tipe', 'in')
            ->where('sumber_type', Pemasukan::class)
            ->where($filterToko)
            ->whereHasMorph('sumber', [Pemasukan::class], function ($q) {
                $q->whereNotIn('pemasukan_tipe_id', [1, 2])
                    ->whereNull('deleted_at');
            });
        $applyDateFilter($lainnyaQuery, 'tanggal');
        $lainnya = $lainnyaQuery->sum('total_nominal');

        $nilaiReturMemberQuery = KasTransaksi::where('sumber_type', ReturMember::class)
            ->where($filterToko);
        $applyDateFilter($nilaiReturMemberQuery, 'tanggal');
        $nilaiReturMember = $nilaiReturMemberQuery
            ->selectRaw("SUM(CASE WHEN tipe = 'out' THEN total_nominal WHEN tipe = 'in' THEN -total_nominal ELSE 0 END) as total")
            ->value('total') ?? 0;

        // 1.3 Pembatalan Transaksi Bulan Ini (Langsung memotong Pendapatan Umum)
        $pembatalanTrxQuery = KasTransaksi::where('tipe', 'out')
            ->where('kategori', 'Pembatalan Transaksi')
            ->where($filterToko);
        $applyDateFilter($pembatalanTrxQuery, 'tanggal');
        $pembatalanTrx = $pembatalanTrxQuery->sum('total_nominal');

        // 1.4 Pembatalan Transaksi Bulan Lalu (Ditampilkan di laporan 1.3)
        $pembatalanTrxBulanLaluQuery = KasTransaksi::where('tipe', 'out')
            ->where('kategori', 'Pembatalan Transaksi Bulan Lalu')
            ->where($filterToko);
        $applyDateFilter($pembatalanTrxBulanLaluQuery, 'tanggal');
        $pembatalanTrxBulanLalu = $pembatalanTrxBulanLaluQuery->sum('total_nominal');

        // Pengeluaran Tipe ID 15 (Memotong Pendapatan Umum langsung, tidak tampil di Beban)
        $pengeluaranTipe15Query = KasTransaksi::where('tipe', 'out')
            ->where('sumber_type', Pengeluaran::class)
            ->where($filterToko)
            ->whereHasMorph('sumber', [Pengeluaran::class], function ($q) {
                $q->where('pengeluaran_tipe_id', 15)
                    ->whereNull('deleted_at');
            });
        $applyDateFilter($pengeluaranTipe15Query, 'tanggal');
        $pengeluaranTipe15 = $pengeluaranTipe15Query->sum('total_nominal');

        $pendapatanNonTransaksiQuery = DompetSaldo::where($filterToko)
            ->whereColumn('harga_beli', '<', 'saldo');
        $applyDateFilter($pendapatanNonTransaksiQuery, 'created_at');
        $pendapatanNonTransaksi = $pendapatanNonTransaksiQuery
            ->selectRaw('SUM(saldo - harga_beli) as total')
            ->value('total') ?? 0;

        // 1.3 Pendapatan Lainnya (Pemasukan non-modal, mis. Penjualan Lainnya)
        $pendapatanLainnya = $lainnya;

        // 1.4 Retur/Lainnya (Selisih Untung/Rugi Retur Supplier + Pendapatan Non-Transaksi)
        $pendapatanReturLainnya = $pendapatanNonTransaksi + $selisihReturSuplier;

        // Pendapatan Umum Bersih (dikurangi retur member, pembatalan bulan ini, DAN pengeluaran tipe ID 15)
        $penjualanUmum = $penjualanUmumRaw - $nilaiReturMember - $pembatalanTrx - $pengeluaranTipe15;

        // Total pendapatan akhir termasuk pengurangan Pembatalan Transaksi Bulan Lalu
        $totalPendapatan = $penjualanUmum + $pendapatanLainnya + $pendapatanReturLainnya - $pembatalanTrxBulanLalu;

        // ============================
        // HPP
        // ============================

        $hppTrxRawQuery = KasTransaksi::where('kas_transaksi.tipe', 'in')
            ->where('kas_transaksi.sumber_type', TransaksiKasirHarian::class)
            ->where($filterToko)
            ->join('transaksi_kasir_harian', 'kas_transaksi.sumber_id', '=', 'transaksi_kasir_harian.id');
        $applyDateFilter($hppTrxRawQuery, 'kas_transaksi.tanggal');
        $hppTrxRaw = $hppTrxRawQuery->sum('transaksi_kasir_harian.total_harga_beli');

        $hppKoreksiQuery = PembelianBarangDetailAdjustment::query();
        $applyTokoDirect($hppKoreksiQuery, 'toko_id');
        $periodeFilter = \Carbon\Carbon::createFromDate($year, $month, 1)->format('Y-m');
        $hppKoreksiQuery->where(function ($q) use ($isNeraca, $periodeFilter, $startDate, $endDate) {
            if ($isNeraca) {
                $q->where('periode_koreksi', '<=', $periodeFilter)
                    ->orWhere(function ($sub) use ($endDate) {
                        $sub->whereNull('periode_koreksi')->where('created_at', '<=', $endDate);
                    });
            } else {
                $q->where('periode_koreksi', $periodeFilter)
                    ->orWhere(function ($sub) use ($startDate, $endDate) {
                        $sub->whereNull('periode_koreksi')->whereBetween('created_at', [$startDate, $endDate]);
                    });
            }
        });
        $hppKoreksi = $hppKoreksiQuery->sum('nominal_laba_rugi');

        $returMemberIdsQuery = KasTransaksi::where('tipe', 'out')
            ->where('sumber_type', ReturMember::class)
            ->where($filterToko);
        $applyDateFilter($returMemberIdsQuery, 'tanggal');

        $hppretur = ReturMemberDetail::whereIn('retur_id', $returMemberIdsQuery->select('sumber_id')->distinct())
            ->where('qty_refund', '>', 0)
            ->sum('total_hpp');

        // HPP Pembatalan Transaksi Bulan Ini (Langsung memotong HPP Pendapatan Umum)
        $hppPembatalanTrxQuery = KasTransaksi::where('kategori', 'HPP Pembatalan Transaksi')
            ->where($filterToko);
        $applyDateFilter($hppPembatalanTrxQuery, 'tanggal');
        $hppPembatalanTrx = $hppPembatalanTrxQuery->sum('total_nominal');

        // HPP Pembatalan Transaksi Bulan Lalu (Ditampilkan di laporan 2.3)
        $hppPembatalanTrxBulanLaluQuery = KasTransaksi::where('kategori', 'HPP Pembatalan Transaksi Bulan Lalu')
            ->where($filterToko);
        $applyDateFilter($hppPembatalanTrxBulanLaluQuery, 'tanggal');
        $hppPembatalanTrxBulanLalu = $hppPembatalanTrxBulanLaluQuery->sum('total_nominal');

        $hppSelisihTopupQuery = KasTransaksi::where('tipe', 'out')
            ->where('sumber_type', DompetSaldo::class)
            ->where('keterangan', 'Selisih Top-up')
            ->where($filterToko);
        $applyDateFilter($hppSelisihTopupQuery, 'tanggal');
        $hppSelisihTopup = $hppSelisihTopupQuery->sum('total_nominal');

        // HPP Penjualan Bersih (setelah dipotong HPP pembatalan bulan ini)
        $hppPenjualan = $hppTrxRaw - $hppretur + $hppKoreksi - $hppPembatalanTrx;

        // Total HPP akhir termasuk pengurangan HPP Pembatalan Transaksi Bulan Lalu & Retur Supplier
        $total_hpp = $hppPenjualan - $hppPembatalanTrxBulanLalu - $hppReturSuplier;

        // ============================
        // BEBAN OPERASIONAL
        // ============================

        $pengeluaranQuery = KasTransaksi::where('tipe', 'out')
            ->where('sumber_type', Pengeluaran::class)
            ->where($filterToko)
            ->join('pengeluaran', 'kas_transaksi.sumber_id', '=', 'pengeluaran.id')
            ->whereNull('pengeluaran.deleted_at');
        $applyDateFilter($pengeluaranQuery, 'kas_transaksi.tanggal');

        $pengeluaran = $pengeluaranQuery->selectRaw('pengeluaran.pengeluaran_tipe_id, SUM(kas_transaksi.total_nominal) as total')
            ->groupBy('pengeluaran.pengeluaran_tipe_id')
            ->get()
            ->keyBy('pengeluaran_tipe_id');

        $bebanOperasional = [];
        $totalBeban = 0;

        // Exclude pengeluaran_tipe_id: 11 (Aset), 12 (Bagi Hasil Mitra), 13 (Bagi Hasil Pusat), 14 (Laba Dibagikan Owner), 15 (Potongan Pendapatan Umum)
        $jenisList = PengeluaranTipe::whereNotIn('id', [11, 12, 13, 14, 15])->get();
        $handledTipeIds = array_merge($jenisList->pluck('id')->all(), [11, 12, 13, 14, 15]);

        foreach ($jenisList as $index => $jenis) {
            $nilai = isset($pengeluaran[$jenis->id]) ? (int) $pengeluaran[$jenis->id]->total : 0;
            $bebanOperasional[] = [
                'label' => '3.'.($index + 1).' '.$jenis->tipe,
                'value' => $nilai,
            ];
            $totalBeban += $nilai;
        }

        // Tangkap pengeluaran dengan pengeluaran_tipe_id NULL atau tidak terdaftar (selain 11-15)
        $pengeluaranLainnyaTakTerkategori = 0;
        foreach ($pengeluaran as $tipeId => $row) {
            if ($tipeId === '' || $tipeId === null || ! in_array((int) $tipeId, $handledTipeIds, true)) {
                $pengeluaranLainnyaTakTerkategori += (int) $row->total;
            }
        }

        $stockHilangQuery = StockBarangBermasalah::query()
            ->join('stock_barang_batch as batch', 'batch.id', '=', 'stock_barang_bermasalah.stock_barang_batch_id')
            ->where('stock_barang_bermasalah.status', 'hilang');
        $applyTokoDirect($stockHilangQuery, 'stock_barang_bermasalah.toko_id');
        $applyDateFilter($stockHilangQuery, 'stock_barang_bermasalah.created_at');
        $stockHilang = $stockHilangQuery->selectRaw('SUM(stock_barang_bermasalah.qty * batch.harga_beli) as total')->value('total') ?? 0;

        $stockMatiQuery = StockBarangBermasalah::query()
            ->join('stock_barang_batch as batch', 'batch.id', '=', 'stock_barang_bermasalah.stock_barang_batch_id')
            ->where('stock_barang_bermasalah.status', 'mati');
        $applyTokoDirect($stockMatiQuery, 'stock_barang_bermasalah.toko_id');
        $applyDateFilter($stockMatiQuery, 'stock_barang_bermasalah.created_at');
        $stockMati = $stockMatiQuery->selectRaw('SUM(stock_barang_bermasalah.qty * batch.harga_beli) as total')->value('total') ?? 0;

        $nextNumber = count($jenisList) + 1;
        $bebanOperasional[] = [
            'label' => '3.'.$nextNumber.' Selisih Top-up Saldo Digital',
            'value' => (int) $hppSelisihTopup,
        ];
        $totalBeban += $hppSelisihTopup;

        if ($isMitra) {
            $nextNumber++;
            $bebanOperasional[] = [
                'label' => '3.'.$nextNumber.' Stok Mati/Rusak',
                'value' => (int) $stockMati,
            ];
            $totalBeban += $stockMati;
        } else {
            $nextNumber++;
            $bebanOperasional[] = [
                'label' => '3.'.$nextNumber.' Stok Hilang',
                'value' => (int) $stockHilang,
            ];
            $totalBeban += $stockHilang;

            $nextNumber++;
            $bebanOperasional[] = [
                'label' => '3.'.$nextNumber.' Stok Mati/Rusak',
                'value' => (int) $stockMati,
            ];
            $totalBeban += $stockMati;
        }

        if ($pengeluaranLainnyaTakTerkategori > 0) {
            $nextNumber++;
            $bebanOperasional[] = [
                'label' => '3.'.$nextNumber.' Pengeluaran Lainnya',
                'value' => (int) $pengeluaranLainnyaTakTerkategori,
            ];
            $totalBeban += $pengeluaranLainnyaTakTerkategori;
        }

        $bebanOperasional[] = [
            'label' => 'Total Beban Operasional',
            'value' => (int) $totalBeban,
        ];

        // ============================
        // IV. Bagi Hasil / Dividen / Laba Dibagikan
        // ============================

        $bagiHasilTokoUtama = isset($pengeluaran[13]) ? (int) $pengeluaran[13]->total : 0;
        $bagiHasilOwner = isset($pengeluaran[12]) ? (int) $pengeluaran[12]->total : 0;
        $labaDibagikanOwner = isset($pengeluaran[14]) ? (int) $pengeluaran[14]->total : 0;

        $totalDividenBagiHasil = $bagiHasilTokoUtama + $bagiHasilOwner;
        $labaOperasional = $totalPendapatan - $total_hpp - $totalBeban;

        if ($isMitra) {
            $total_labarugi = $labaOperasional - $totalDividenBagiHasil - $labaDibagikanOwner;
        } elseif ($isChild) {
            $total_labarugi = $labaOperasional - $labaDibagikanOwner - $totalDividenBagiHasil;
        } else {
            $total_labarugi = $labaOperasional - $labaDibagikanOwner - $totalDividenBagiHasil;
        }

        if ($isNeraca) {
            return (int) $total_labarugi;
        }

        return $this->getDetailLaporan(
            (int) $penjualanUmum,
            (int) $pendapatanLainnya,
            (int) $pendapatanReturLainnya,
            (int) $pembatalanTrxBulanLalu,
            (int) $hppReturSuplier,
            (int) $totalPendapatan,
            (int) $hppPenjualan,
            (int) $hppPembatalanTrxBulanLalu,
            (int) $total_hpp,
            $bebanOperasional,
            (int) $bagiHasilTokoUtama,
            (int) $bagiHasilOwner,
            (int) $labaDibagikanOwner,
            (int) $totalDividenBagiHasil,
            (int) $total_labarugi,
            (int) $pendapatanNonTransaksi,
            $singkatanToko,
            $isMitra,
            $isChild
        );
    }

    protected function getDetailLaporan(
        $penjualanUmum,
        $pendapatanLainnya,
        $pendapatanReturLainnya,
        $pembatalanTrxBulanLalu,
        $hppReturSuplier,
        $totalPendapatan,
        $hppPenjualan,
        $hppPembatalanTrxBulanLalu,
        $total_hpp,
        $bebanOperasional,
        $bagiHasilTokoUtama,
        $bagiHasilOwner,
        $labaDibagikanOwner,
        $totalDividenBagiHasil,
        $total_labarugi,
        $pendapatanNonTransaksi,
        $singkatanToko = '',
        $isMitra = false,
        $isChild = false
    ) {
        $laporan = [
            [
                'I. Pendapatan',
                [
                    ['1.1 Pendapatan Umum', RupiahGenerate::build($penjualanUmum)],
                    ['1.2 Pembatalan Transaksi Bulan Lalu', RupiahGenerate::build(-abs($pembatalanTrxBulanLalu))],
                    ['1.3 Pendapatan Lainnya', RupiahGenerate::build($pendapatanLainnya)],
                    ['1.4 Retur/Lainnya', RupiahGenerate::build($pendapatanReturLainnya)],
                    ['Total Pendapatan', RupiahGenerate::build($totalPendapatan)],
                ],
            ],
            [
                'II. HPP',
                [
                    ['2.1 HPP Pendapatan Umum', RupiahGenerate::build($hppPenjualan)],
                    ['2.2 HPP Pembatalan Transaksi Bulan Lalu', RupiahGenerate::build(-abs($hppPembatalanTrxBulanLalu))],
                    ['Total HPP', RupiahGenerate::build($total_hpp)],
                ],
            ],
            [
                'III. Biaya Pengeluaran',
                array_map(function ($item) {
                    return [$item['label'], RupiahGenerate::build($item['value'])];
                }, $bebanOperasional),
            ],
        ];

        if ($isMitra) {
            $labelMitra = '4.2 Bagi Hasil Mitra';
            if (! empty($singkatanToko)) {
                $labelMitra .= " {$singkatanToko}";
            }

            $rowsDividen = [
                ['4.1 Bagi Hasil Pusat', RupiahGenerate::build($bagiHasilTokoUtama)],
                [$labelMitra, RupiahGenerate::build($bagiHasilOwner)],
            ];

            if ($labaDibagikanOwner > 0) {
                $rowsDividen[] = ['4.3 Laba Dibagikan Owner', RupiahGenerate::build($labaDibagikanOwner)];
            }

            $rowsDividen[] = ['Total Bagi Hasil/Dividen', RupiahGenerate::build($totalDividenBagiHasil + $labaDibagikanOwner)];

            $laporan[] = [
                'IV. Bagi Hasil/Dividen',
                $rowsDividen,
            ];

            $laporan[] = [
                'V. Laba Rugi',
                [
                    ['Laba Rugi Ditahan', RupiahGenerate::build($total_labarugi)],
                ],
            ];
        } elseif ($isChild) {
            $laporan[] = [
                'IV. Laba Dibagikan',
                [
                    ['4.1 Laba Dibagikan Owner', RupiahGenerate::build($labaDibagikanOwner)],
                    ['Total Laba Dibagikan', RupiahGenerate::build($labaDibagikanOwner)],
                ],
            ];

            $laporan[] = [
                'V. Laba Rugi',
                [
                    ['Laba Rugi Ditahan', RupiahGenerate::build($total_labarugi)],
                ],
            ];
        } else {
            $laporan[] = [
                'IV. Laba Rugi',
                [
                    ['Laba Rugi Ditahan', RupiahGenerate::build($total_labarugi)],
                ],
            ];
        }

        return $laporan;
    }

    protected function getTotalLabaRugi($total_labarugi)
    {
        return number_format((int) $total_labarugi, 0, ',', '.');
    }
}
