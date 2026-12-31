<?php

namespace App\Services\TransaksiBarang;

use App\Helpers\KasGenerate;
use App\Helpers\KasJenisBarangGenerate;
use App\Helpers\NotaGenerate;
use App\Helpers\RupiahGenerate;
use App\Helpers\TextGenerate;
use App\Models\JenisBarang;
use App\Models\Kas;
use App\Models\KasSaldoHistory;
use App\Models\KasTransaksi;
use App\Models\LabaRugi;
use App\Models\LabaRugiTahunan;
use App\Models\PembelianBarangDetailTemp;
use App\Models\Toko;
use App\Models\TransaksiKasir;
use App\Models\TransaksiKasirDetail;
use App\Models\TransaksiKasirHarian;
use App\Repositories\TransaksiBarang\TransaksiKasirDetailRepo;
use App\Repositories\TransaksiBarang\PembelianBarangRepo;
use App\Services\KasService;
use App\Traits\PaginateResponse;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PembelianBarangService
{
    use PaginateResponse;
    protected $repository;
    protected $repo2;

    public function __construct(PembelianBarangRepo $repository, TransaksiKasirDetailRepo $repo2)
    {
        $this->repository = $repository;
        $this->repo2 = $repo2;
    }

    public function getAll($filter)
    {
        $query = $this->repository->getAll($filter);
        $items = collect(method_exists($query, 'items') ? $query->items() : $query);

        $progressIds = $items->where('status', 'progress')->pluck('id');
        $tempTotals = $progressIds->isNotEmpty()
            ? PembelianBarangDetailTemp::whereIn('pembelian_barang_id', $progressIds)
                ->selectRaw('pembelian_barang_id, SUM(qty) as qty, SUM(harga_beli * qty) as nominal')
                ->groupBy('pembelian_barang_id')
                ->get()
                ->keyBy('pembelian_barang_id')
            : collect();

        $data = $items->map(function ($item) use ($tempTotals) {
            $status = match ($item->status) {
                'success' => 'Sukses',
                'progress' => 'Progres',
                'success_debt' => 'Sukses',
                'completed_debt' => 'Sukses - Hutang',
                default => $item->status,
            };

            $detail = null;
            if ($item->status === 'progress') {
                $detail = $tempTotals->get($item->id);
                $total = RupiahGenerate::build($detail->nominal ?? 0);
                $qty = $detail->qty ?? 0;
            } else {
                $total = RupiahGenerate::build($item->total);
                $qty = $item->qty ?? 0;
            }

            return [
                'id' => $item->id,
                'nota' => $item->nota,
                'qty' => $qty,
                'total' => $total,
                'tanggal' => $item->tanggal->format('d-m-Y H:i:s'),
                'kas' => KasJenisBarangGenerate::labelForKas($item),
                'status' => "{$status}",
                'suplier' => optional($item->supplier)->nama ?? 'Tidak Ada',
                'created_at' => $item->created_at ?? null,
                'created_by' => $item->createdBy->nama ?? 'System',
            ];
        });

        return [
            'data' => [
                'item' => $data,
                'total' => $this->repository->sumNominal($filter)
            ],
            'pagination' => $this->setPaginate($query)
        ];
    }

    public function getDetail($filter)
    {
        $item = $this->repository->getDetail($filter);

        if (!$item) {
            return null;
        }

        $status = match ($item->status) {
            'success'         => 'Sukses',
            'progress'        => 'Progres',
            'success_debt'    => 'Sukses',
            'completed_debt'  => 'Sukses - Hutang',
            default           => $item->status,
        };

        // Ambil detail sesuai status
        if ($item->status === 'progress') {
            $detail = $item->temp;
        } else {
            $detail = $item->detail;
        }

        if ($detail) {
            $detail = $detail->map(function ($d) {
                $nama    = $d->barang->nama ? TextGenerate::smartTail($d->barang->nama) : '-';
                $barcode = $d->barang->barcode ?? '-';

                $d->barang_label = "{$nama} (Barcode: {$barcode})";
                return $d;
            });
        }

        return [
            'id'              => $item->id,
            'nota'            => $item->nota,
            'tipe'            => $item->tipe,
            'jenis_barang_id' => optional($item->kas)->jenis_barang_id,
            'tanggal'         => $item->tanggal->format('Y-m-d H:i:s'),
            'kas'             => KasJenisBarangGenerate::labelForKas($item, null, true),
            'kas_id'          => $item->kas_id,
            'status'          => $status,
            'suplier'         => optional($item->supplier)->nama ?? 'Tidak Ada',
            'suplier_id'       => optional($item->supplier)->id ?? null,
            'toko_group'       => optional($item->tokoGroup)->nama ?? 'Tidak Ada',
            'toko_group_id'    => optional($item->tokoGroup)->id ?? null,
            'created_at'       => $item->created_at,
            'created_by'       => $item->createdBy->nama ?? 'System',
            'detail'           => $detail,
        ];
    }

    public function getTotalNominal($filter)
    {
        return $this->repository->sumNominal($filter);
    }

    public function getNota($limit = 10, $search = null)
    {
        $query = $this->repository->getNota($limit, $search);

        $data = collect($query->items())->map(function ($item) {
            return [
                'id' => $item->id,
                'text' => $item->nota,
            ];
        });

        return [
            'data' => $data,
            'pagination' => $this->setPaginate($query)
        ];
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {

            $memberId = $data['member_id'] === 'guest'
                ? null
                : $data['member_id'];

            $header = $this->repository->create([
                'toko_id'       => $data['toko_id'],
                'nota'          => NotaGenerate::build($data['toko_id'], $data['tanggal']),
                'tanggal'       => $data['tanggal'],
                'total_qty'     => $data['total_qty'],
                'total_nominal' => $data['total_nominal'],
                'total_bayar'   => $data['total_bayar'],
                'total_diskon'  => $data['total_diskon'] ?? 0,
                'metode'        => $data['metode'],
                'member_id'     => $memberId,
                'created_by'    => $data['created_by'],
            ]);

            $savedDetails = collect($data['details'])->map(function ($detail) use ($header) {
                $child = $this->repo2->create([
                    'transaksi_kasir_id'     => $header->id,
                    'stock_barang_batch_id'  => $detail['stock_barang_batch_id'],
                    'qty'                    => $detail['qty'],
                    'nominal'                => $detail['nominal'],
                    'subtotal'               => $detail['qty'] * $detail['nominal'],
                ]);

                $child->load('stockBarangBatch.stockBarang.barang');
                $child->jenis_barang_id = $child->stockBarangBatch->stockBarang->barang->jenis_barang_id;

                if (!$child->jenis_barang_id) {
                    throw new \Exception("Jenis barang tidak ditemukan untuk stock_barang_batch_id {$detail['stock_barang_batch_id']}");
                }

                // ----------------------------
                // Update stok batch & stok barang
                // ----------------------------
                $batch = $child->stockBarangBatch;
                $stockBarang = $batch->stockBarang;

                if ($batch->qty_sisa < $child->qty) {
                    throw new \Exception("Stok batch tidak cukup untuk stock_barang_batch_id {$batch->id}");
                }

                $batch->qty_sisa -= $child->qty;
                $batch->save();

                $stockBarang->stok -= $child->qty;
                if ($stockBarang->stok < 0) $stockBarang->stok = 0; // aman
                $stockBarang->save();

                // ----------------------------
                // Hitung total HPP per detail
                // ----------------------------
                $child->total_hpp = $child->qty * $stockBarang->hpp_baru;
                $child->total_hpp_batch = $child->qty * $batch->hpp_baru;

                return $child;
            });

            $grouped = $savedDetails->groupBy(fn($d) => $d->jenis_barang_id);

            foreach ($grouped as $jenisId => $rows) {
                $kas = Kas::where('toko_id', $data['toko_id'])
                    ->where('jenis_barang_id', $jenisId)
                    ->where('tipe_kas', 'kecil')
                    ->first();

                if (!$kas) {
                    throw new \Exception("Kas kecil untuk jenis_barang_id {$jenisId} belum dibuat.");
                }

                $total_qty = $rows->sum(fn($r) => $r->qty);
                $total_nominal = $rows->sum(fn($r) => $r->subtotal);
                $total_hpp = $rows->sum(fn($r) => $r->total_hpp);
                $total_hpp_batch = $rows->sum(fn($r) => $r->total_hpp_batch);

                $rekap = TransaksiKasirHarian::firstOrNew([
                    'toko_id'        => $header->toko_id,
                    'tanggal'        => Carbon::parse($header->tanggal)->toDateString(),
                    'jenis_barang_id' => $jenisId,
                    'kas_id'         => $kas->id,
                ]);

                if (!$rekap->exists) {
                    $rekap->kas_id = $kas->id;
                    $rekap->total_transaksi = 1;
                    $rekap->total_qty = $total_qty;
                    $rekap->total_nominal = $total_nominal;
                    $rekap->total_diskon = 0;
                    $rekap->total_bayar = $total_nominal;
                    $rekap->total_hpp = $total_hpp;
                    $rekap->total_hpp_batch = $total_hpp_batch;
                } else {
                    $rekap->total_transaksi += 1;
                    $rekap->total_qty += $total_qty;
                    $rekap->total_nominal += $total_nominal;
                    $rekap->total_bayar += $total_nominal;
                    $rekap->total_hpp += $total_hpp;
                    $rekap->total_hpp_batch = $total_hpp_batch;
                }

                $rekap->updated_by = $header->created_by;
                $rekap->save();

                $this->syncKasForRekap($rekap, $header->tanggal);
            }

            return $header->load('details');
        });
    }

    protected function syncKasForRekap(TransaksiKasirHarian $rekap, $tanggal = null)
    {
        $toko = Toko::find($rekap->toko_id);

        if (!$toko) {
            throw new \Exception("Toko tidak ditemukan.");
        }

        $kas = Kas::where('toko_id', $toko->id)
            ->where('tipe_kas', 'kecil')
            ->where('jenis_barang_id', $rekap->jenis_barang_id)
            ->first();

        if (!$kas) {
            throw new \Exception(
                "Kas kecil untuk jenis_barang_id {$rekap->jenis_barang_id} belum dibuat."
            );
        }

        $jenisNama = JenisBarang::find($rekap->jenis_barang_id)?->nama_jenis_barang ?? "-";

        KasService::kasir(
            toko_id: $toko->id,
            jenis_barang_id: $rekap->jenis_barang_id,
            tipe_kas: $kas->tipe_kas,
            total_nominal: $rekap->total_bayar,
            item: 'kecil',
            kategori: 'Transaksi Kasir',
            keterangan: "Kas {$jenisNama}",
            sumber: $rekap,
        );
    }

    public function count()
    {
        return $this->repository->count();
    }

    public function getLaporan($filter)
    {
        $query = $this->repository->getLaporan($filter);

        $data = collect(method_exists($query, 'items') ? $query->items() : $query)->map(function ($item) {
            return [
                'total_qty' => $item->total_qty,
                'total_transaksi' => $item->total_transaksi,
                'total_nominal' => RupiahGenerate::build($item->total_nominal),
                'suplier' => optional($item->supplier)->nama ?? 'Tidak Ada',
            ];
        });

        return [
            'data' => [
                'item' => $data,
            ],
            'pagination' => $this->setPaginate($query)
        ];
    }

        public function delete(string $publicId, array $data): bool
    {
        return DB::transaction(function () use ($publicId, $data) {

            $header = TransaksiKasir::where('public_id', $publicId)->firstOrFail();

            $details = TransaksiKasirDetail::with(
                'stockBarangBatch.stockBarang.barang'
            )->where('transaksi_kasir_id', $header->id)->get();

            if ($details->isEmpty()) {
                return false;
            }

            $tokoId  = $header->toko_id;
            $tanggal = Carbon::parse($header->tanggal);
            $tahun   = $tanggal->year;
            $bulan   = $tanggal->month;

            /**
             * =====================================================
             * 1. GROUP DETAIL BERDASARKAN JENIS BARANG
             * =====================================================
             */
            $grouped = $details->groupBy(function ($detail) {
                $jenisId = $detail->stockBarangBatch
                    ->stockBarang
                    ->barang
                    ->jenis_barang_id ?? null;

                if (!$jenisId) {
                    throw new \Exception(
                        "Jenis barang tidak ditemukan untuk detail ID {$detail->id}"
                    );
                }

                return $jenisId;
            });

            /**
             * =====================================================
             * 2. ROLLBACK KAS, LABA RUGI, REKAP HARIAN
             * =====================================================
             */
            foreach ($grouped as $jenisId => $rows) {

                $rekap = TransaksiKasirHarian::where([
                    'toko_id'         => $tokoId,
                    'tanggal'         => $tanggal->toDateString(),
                    'jenis_barang_id' => $jenisId,
                ])->first();

                if (!$rekap) continue;

                $kasTransaksi = KasTransaksi::where([
                    'kas_id'      => $rekap->kas_id,
                    'sumber_type' => TransaksiKasirHarian::class,
                    'sumber_id'   => $rekap->id,
                ])->first();

                /**
                 * -------------------------------
                 * HITUNG NILAI TRANSAKSI INI
                 * -------------------------------
                 */
                $nominalTrx = $rows->sum('subtotal');
                $qtyTrx     = $rows->sum('qty');

                $hppTrx = $rows->sum(function ($detail) {
                    return $detail->qty * $detail->stockBarangBatch->stockBarang->hpp_baru;
                });

                $hppBatchTrx = $rows->sum(function ($detail) {
                    return $detail->qty * $detail->stockBarangBatch->hpp_baru;
                });


                /**
                 * -------------------------------
                 * 1. KURANGI KAS TRANSAKSI
                 * -------------------------------
                 */
                if ($kasTransaksi) {
                    $kasTransaksi->total_nominal = max(
                        0,
                        $kasTransaksi->total_nominal - $nominalTrx
                    );
                    $kasTransaksi->save();
                }

                /**
                 * -------------------------------
                 * 2. KURANGI SALDO KAS
                 * -------------------------------
                 */
                $kas = Kas::find($rekap->kas_id);
                if ($kas) {
                    $kas->saldo = max(0, $kas->saldo - $nominalTrx);
                    $kas->save();
                }

                $history = KasSaldoHistory::where([
                    'kas_id' => $kas->id,
                    'tahun'  => $tahun,
                    'bulan'  => $bulan,
                ])->first();

                if ($history) {
                    $history->saldo_akhir = max(0, $kas->saldo);
                    $history->save();
                }

                /**
                 * -------------------------------
                 * 3. ROLLBACK LABA RUGI BULANAN
                 * -------------------------------
                 */
                $labaRugi = LabaRugi::where([
                    'toko_id' => $tokoId,
                    'tahun'   => $tahun,
                    'bulan'   => $bulan,
                ])->first();

                if ($labaRugi) {
                    $labaRugi->pendapatan = max(0, $labaRugi->pendapatan - $nominalTrx);
                    $labaRugi->beban      = max(0, $labaRugi->beban - $hppTrx);
                    $labaRugi->laba_bersih =
                        $labaRugi->pendapatan - $labaRugi->beban;
                    $labaRugi->save();
                }

                /**
                 * -------------------------------
                 * 4. ROLLBACK LABA RUGI TAHUNAN
                 * -------------------------------
                 */
                $labaRugiTahunan = LabaRugiTahunan::where([
                    'toko_id' => $tokoId,
                    'tahun'   => $tahun,
                ])->first();

                if ($labaRugiTahunan) {
                    $labaRugiTahunan->pendapatan = max(
                        0,
                        $labaRugiTahunan->pendapatan - $nominalTrx
                    );
                    $labaRugiTahunan->beban = max(
                        0,
                        $labaRugiTahunan->beban - $hppTrx
                    );
                    $labaRugiTahunan->laba_bersih =
                        $labaRugiTahunan->pendapatan - $labaRugiTahunan->beban;
                    $labaRugiTahunan->save();
                }

                /**
                 * -------------------------------
                 * 5. UPDATE REKAP (TANPA TRANSAKSI COUNT)
                 * -------------------------------
                 */
                $rekap->total_qty       = max(0, $rekap->total_qty - $qtyTrx);
                $rekap->total_nominal   = max(0, $rekap->total_nominal - $nominalTrx);
                $rekap->total_bayar     = max(0, $rekap->total_bayar - $nominalTrx);
                $rekap->total_hpp       = max(0, $rekap->total_hpp - $hppTrx);
                $rekap->total_hpp_batch = max(0, $rekap->total_hpp_batch - $hppBatchTrx);

                $rekap->save();
            }

            /**
             * =====================================================
             * 3. KURANGI TOTAL_TRANSAKSI SEKALI SAJA
             * =====================================================
             */
            foreach ($grouped as $jenisId => $rows) {

                $rekap = TransaksiKasirHarian::where([
                    'toko_id'         => $tokoId,
                    'tanggal'         => $tanggal->toDateString(),
                    'jenis_barang_id' => $jenisId,
                ])->first();

                if (!$rekap) continue;

                // transaksi cuma dikurangin SEKALI per rekap
                if ($rekap->total_transaksi > 0) {
                    $rekap->total_transaksi -= 1;
                    $rekap->save();
                }
            }

            /**
             * =====================================================
             * 4. ROLLBACK STOK & STOCK BULANAN
             * =====================================================
             */
            $stockBulananService = app(\App\Services\StockBulananService::class);
            foreach ($details as $detail) {
                $batch  = $detail->stockBarangBatch;
                $barang = $batch->stockBarang;

                $batch->qty_sisa += $detail->qty;
                $batch->save();

                $barang->stok += $detail->qty;
                $barang->save();

                $jenisBarangId = $barang->barang->jenis_barang_id ?? null;
                if ($jenisBarangId) {
                    $stockBulananService->kurangiStokKeluar(
                        tokoId: $tokoId,
                        jenisBarangId: (int) $jenisBarangId,
                        qty: (int) $detail->qty,
                        nilaiAset: (float) ($detail->qty * ($batch->harga_beli ?? 0)),
                        tanggal: $tanggal->toDateString()
                    );
                }
            }

            /**
             * =====================================================
             * 5. DELETE DETAIL & HEADER
             * =====================================================
             */
            foreach ($details as $detail) {
                $detail->deleted_by = $data['deleted_by'] ?? null;
                $detail->save();
                $detail->delete();
            }

            if ($header) {
                $header->deleted_by = $data['deleted_by'] ?? null;
                $header->save();
                $header->delete();
            }

            return true;
        });
    }
}
