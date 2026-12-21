<?php

namespace App\Services;

use App\Helpers\AssetGenerate;
use App\Helpers\LogAktivitasGenerate;
use App\Helpers\NotaGenerate;
use App\Helpers\RupiahGenerate;
use App\Models\Barang;
use App\Models\StockBarang;
use App\Models\StockBarangBatch;
use App\Repositories\KasirDetailRepository;
use App\Repositories\ReturMemberDetailBatchRepository;
use App\Repositories\ReturMemberDetailRepository;
use App\Repositories\ReturMemberRepository;
use App\Repositories\StokBarangDetailRepository;
use App\Repositories\StokBarangRepository;
use App\Traits\PaginateResponse;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReturMemberService
{
    use PaginateResponse;

    private const MAX_BULAN_KOREKSI = 3;

    protected $repository;

    protected $detailRepo;

    protected $kasirRepo;

    protected $stokRepo;

    protected $stokDetailRepo;

    protected $returMemberDetailBatchRepository;

    public function __construct(
        ReturMemberRepository $repository,
        ReturMemberDetailRepository $detailRepo,
        KasirDetailRepository $kasirRepo,
        StokBarangDetailRepository $stokDetailRepo,
        StokBarangRepository $stokRepo,
        ReturMemberDetailBatchRepository $returMemberDetailBatchRepository
    ) {
        $this->repository = $repository;
        $this->detailRepo = $detailRepo;
        $this->kasirRepo = $kasirRepo;
        $this->stokRepo = $stokRepo;
        $this->stokDetailRepo = $stokDetailRepo;
        $this->returMemberDetailBatchRepository = $returMemberDetailBatchRepository;
    }

    public function getTotalHarga()
    {
        $hpp = $this->detailRepo->sumHppBarang();
        $refund = $this->detailRepo->sumRefund();

        return [
            'hpp' => [
                'total' => $hpp,
                'format' => 'Rp '.number_format($hpp, 0, ',', '.'),
            ],
            'refund' => [
                'total' => $refund,
                'format' => 'Rp '.number_format($refund, 0, ',', '.'),
            ],
        ];
    }

    public function getAll($filter)
    {
        $query = $this->repository->getAll($filter);

        $data = collect($query->items())->map(function ($item) {
            $details = $this->detailRepo->getByReturId($item->id);

            $totalDiganti = 0;
            $totalRefundQty = 0;
            $totalHpp = 0;
            $totalRefund = 0;

            foreach ($details as $d) {
                if (! empty($d->qty_barang)) {
                    $totalDiganti += $d->qty_barang;
                }
                if (! empty($d->qty_refund)) {
                    $totalRefundQty += $d->qty_refund;
                }

                $totalHpp += (float) $d->total_hpp;
                $totalRefund += (float) $d->total_refund;
            }

            $keterangan = [];
            if ($totalDiganti > 0) {
                $keterangan[] = "{$totalDiganti} diganti";
            }
            if ($totalRefundQty > 0) {
                $keterangan[] = "{$totalRefundQty} direfund";
            }

            return [
                'id' => $item->id,
                'nota' => $item->nota ?? '-',
                'status' => $item->status,
                'toko' => $item->toko->nama ?? null,
                'member' => $item->member->nama ?? 'Guest',
                'tanggal' => $item->tanggal?->format('d-m-Y H:i:s'),
                'created_by' => $item->createdBy->nama ?? 'System',
                'keterangan' => implode(', ', $keterangan),
                'total_hpp_barang' => 'Rp '.number_format($totalHpp, 0, ',', '.'),
                'total_refund' => 'Rp '.number_format($totalRefund, 0, ',', '.'),
            ];
        });

        return [
            'data' => [
                'item' => $data,
                'total' => $this->getTotalHarga(),
            ],
            'pagination' => $this->setPaginate($query),
        ];
    }

    public function getDetail($filter)
    {
        $item = $this->repository->getDetailById($filter->id);
        $itemFormatted = [
            'id' => $item->id,
            'nota' => $item->nota ?? '-',
            'status' => $item->status,
            'member_id' => $item->member_id,
            'member' => $item->member->nama ?? 'Guest',
            'tanggal' => $item->tanggal?->format('d-m-Y H:i:s'),
            'created_by' => $item->createdBy->nama ?? null,
            'nama_toko' => $item->createdBy->toko->nama ?? ($item->toko->nama ?? null),
        ];

        $query = $this->detailRepo->getAll($filter);
        $data = collect($query->items())->map(function ($detail) {
            $isReturKedua = ! empty($detail->parent_detail_id);
            $qtyReturLanjutan = $this->detailRepo->getQtyReturLanjutan((int) $detail->id);
            $hasReturLanjutan = $qtyReturLanjutan > 0;
            $sisaReturKedua = (! $isReturKedua && $detail->tipe_kompensasi === 'barang')
                ? max(0, (int) $detail->qty_barang - $qtyReturLanjutan)
                : 0;

            if ($isReturKedua) {
                $parent = $this->detailRepo->find($detail->parent_detail_id);
                $sudahReturLain = $parent
                    ? $this->detailRepo->getQtyReturLanjutan((int) $parent->id, (int) $detail->id)
                    : 0;
                $qtyMaxEdit = $parent
                    ? max(0, (int) $parent->qty_barang - $sudahReturLain)
                    : (int) $detail->qty_request;
            } else {
                $kasir = $detail->transaksi_kasir_detail_id
                    ? $this->kasirRepo->findById($detail->transaksi_kasir_detail_id)
                    : null;
                $qtyMaxEdit = $kasir
                    ? max(0, (int) $kasir->qty - (int) ($kasir->retur_qty ?? 0) + (int) $detail->qty_request)
                    : (int) $detail->qty_request;
            }
            $stokGlobal = $this->stokRepo->findByBarangId($detail->barang_id);
            $stokTersedia = (int) ($stokGlobal->stok ?? 0) + (int) ($detail->qty_barang ?? 0);

            $stock = $detail->batch?->map(function ($batch) {
                $stokDetail = $batch->stokDetail;

                $qty = $batch->qty ?? 0;
                $qrcode = $stokDetail?->qrcode ?? '-';
                $tanggal = $stokDetail?->created_at
                    ? $stokDetail->created_at->format('d-m-Y H:i:s')
                    : '-';

                $img = $qrcode !== '-'
                    ? AssetGenerate::build("qrcodes/pembelian/{$qrcode}.png")
                    : null;

                return [
                    'qty' => $qty,
                    'qrcode' => $qrcode,
                    'created_at' => $tanggal,
                    'html' => "
                        <div style='display:flex;align-items:center;gap:8px;' class='p-1'>
                            ".($img ? "<img src='{$img}' width='28' height='28' style='border-radius:3px;'>" : '')."
                            <div style='display:flex;flex-direction:column;line-height:1.2;'>
                                <span style='font-weight:550;font-size:12px;'>{$qrcode}</span>
                                <small class='text-dark'>
                                    Stok: {$qty} — Tgl masuk: {$tanggal}
                                </small>
                            </div>
                        </div>
                    ",
                ];
            })->values();

            return [
                'id' => $detail->id,
                'barang' => $detail->barang->nama ?? null,
                'supplier' => $detail->supplier->nama ?? null,
                'tipe_kompensasi' => $detail->tipe_kompensasi,
                'format_harga_jual' => 'Rp '.number_format($detail->harga_jual, 0, ',', '.'),
                'format_hpp' => 'Rp '.number_format($detail->hpp, 0, ',', '.'),
                'format_total_hpp_barang' => 'Rp '.number_format($detail->total_hpp_barang, 0, ',', '.'),
                'format_jumlah_refund' => 'Rp '.number_format($detail->jumlah_refund, 0, ',', '.'),
                'format_total_refund' => 'Rp '.number_format($detail->total_refund, 0, ',', '.'),
                'qty_request' => $detail->qty_request,
                'qty_barang' => $detail->qty_barang,
                'qty_refund' => $detail->qty_refund,
                'qty_ke_supplier' => $detail->qty_ke_supplier ?? 0,
                'stock' => $stock,
                'qty_max_edit' => $qtyMaxEdit,
                'stok_tersedia' => $stokTersedia,
                'parent_detail_id' => $detail->parent_detail_id,
                'is_retur_kedua' => $isReturKedua,
                'has_retur_lanjutan' => $hasReturLanjutan,
                'sisa_retur_kedua' => $sisaReturKedua,
                'can_retur_kedua' => $sisaReturKedua > 0,
                'can_edit' => (int) ($detail->qty_ke_supplier ?? 0) === 0 && ! $hasReturLanjutan,
            ];
        });

        return [
            'data' => [
                'item' => $itemFormatted,
                'detail' => $data,
            ],
            'pagination' => $this->setPaginate($query),
        ];
    }

    public function print(int $id): array
    {
        $retur = $this->repository->getModel()
            ->with([
                'toko:id,nama,alamat',
                'member:id,nama,alamat',
                'createdBy:id,nama',
                'detail.barang:id,nama',
                'detail.transaksiKasirDetail:id,qrcode',
                'detail.parentDetail.retur:id,nota',
            ])
            ->findOrFail($id);

        $details = $retur->detail->map(function ($d) {
            $tipe = $this->resolveTipeKompensasi($d->toArray());
            $qrcode = $d->transaksiKasirDetail?->qrcode ?? '-';

            $qtyBarang = (int) ($d->qty_barang ?? 0);
            $qtyRefund = (int) ($d->qty_refund ?? 0);
            $totalRefund = (float) ($d->total_refund ?? 0);

            return [
                'nama_barang' => $d->barang->nama ?? '-',
                'qrcode' => $qrcode,
                'tipe_kompensasi' => $tipe,
                'is_retur_kedua' => ! empty($d->parent_detail_id),
                'parent_nota' => $d->parentDetail?->retur?->nota,
                'qty_request' => (int) ($d->qty_request ?? 0),
                'qty_barang' => $qtyBarang,
                'qty_refund' => $qtyRefund,
                'harga_jual' => RupiahGenerate::build((float) ($d->harga_jual ?? 0)),
                'total_refund' => RupiahGenerate::build($totalRefund),
            ];
        })->values();

        $totalQtyRequest = (int) $retur->detail->sum('qty_request');
        $totalQtyBarang = (int) $retur->detail->sum('qty_barang');
        $totalQtyRefund = (int) $retur->detail->sum('qty_refund');
        $totalRefundNominal = (float) $retur->detail->sum('total_refund');

        return [
            'toko' => [
                'nama' => $retur->toko->nama ?? '-',
                'alamat' => $retur->toko->alamat ?? '-',
            ],
            'nota' => [
                'no_nota' => $retur->nota ?? '-',
                'tanggal' => $retur->tanggal?->format('d-m-Y H:i:s') ?? '-',
                'member' => $retur->member->nama ?? 'Guest',
                'alamat_member' => $retur->member->alamat ?? null,
                'kasir' => $retur->createdBy->nama ?? '-',
                'status' => $retur->status ?? '-',
            ],
            'detail' => $details,
            'total' => [
                'total_qty_request' => $totalQtyRequest,
                'total_qty_barang' => $totalQtyBarang,
                'total_qty_refund' => $totalQtyRefund,
                'total_refund' => RupiahGenerate::build($totalRefundNominal),
            ],
            'footer' => 'Simpan nota ini sebagai bukti retur. Maksimal 1x tukar barang.',
        ];
    }

    public function updateDetail(int $detailId, array $data)
    {
        return DB::transaction(function () use ($detailId, $data) {
            /** @var StockBulananService $stockBulananService */
            $stockBulananService = app(StockBulananService::class);

            $detail = $this->detailRepo->getModel()
                ->with(['retur', 'barang.jenis', 'batch'])
                ->lockForUpdate()
                ->findOrFail($detailId);

            $retur = $detail->retur;
            if (! $retur) {
                throw ValidationException::withMessages(['id' => 'Header retur tidak ditemukan.']);
            }

            $tokoId = (int) $retur->toko_id;
            if ($tokoId !== (int) $data['toko_id']) {
                throw ValidationException::withMessages(['toko_id' => 'Retur ini bukan milik toko Anda.']);
            }

            $barang = $detail->barang;
            if (! $barang || ! $barang->jenis_barang_id) {
                throw ValidationException::withMessages(['barang' => 'Data barang / jenis barang retur tidak ditemukan.']);
            }
            $jenisId = (int) $barang->jenis_barang_id;

            // ------------------------------------------------------------------
            // PERIODE: bulan lalu => koreksi dicatat di bulan berjalan
            // ------------------------------------------------------------------
            $tanggalRetur = Carbon::parse($this->normalizeTanggal($retur->tanggal));
            $isBulanLalu = $tanggalRetur->format('Y-m') < now()->format('Y-m');
            $tanggalEfektif = $isBulanLalu ? Carbon::now() : $tanggalRetur->copy();
            $tglEfektif = $tanggalEfektif->toDateTimeString();

            if ($isBulanLalu) {
                $selisihBulan = (now()->year * 12 + now()->month) - ($tanggalRetur->year * 12 + $tanggalRetur->month);
                if ($selisihBulan > self::MAX_BULAN_KOREKSI) {
                    throw ValidationException::withMessages([
                        'tanggal' => 'Retur lebih dari '.self::MAX_BULAN_KOREKSI.' bulan lalu tidak dapat dikoreksi.',
                    ]);
                }
            }

            // ------------------------------------------------------------------
            // GUARD
            // ------------------------------------------------------------------
            if ((int) ($detail->qty_ke_supplier ?? 0) > 0) {
                throw ValidationException::withMessages([
                    'qty_ke_supplier' => 'Item ini sudah dikirim ke supplier, tidak dapat dikoreksi.',
                ]);
            }

            if ($this->detailRepo->getQtyReturLanjutan((int) $detail->id) > 0) {
                throw ValidationException::withMessages([
                    'id' => 'Item ini sudah memiliki retur lanjutan (retur ke-2), tidak dapat dikoreksi.',
                ]);
            }

            // ------------------------------------------------------------------
            // NILAI LAMA & BARU
            // ------------------------------------------------------------------
            $oldTipe = $this->resolveTipeKompensasi($detail->toArray());
            $oldQtyRequest = (int) $detail->qty_request;
            $oldQtyBarang = (int) ($detail->qty_barang ?? 0);
            $oldQtyRefund = (int) ($detail->qty_refund ?? 0);
            $oldTotalRefund = (float) ($detail->total_refund ?? 0);
            $oldTotalHpp = (float) ($detail->total_hpp ?? ($oldQtyRequest * (float) $detail->hpp));

            $hpp = (float) ($detail->hpp ?? 0);
            $hargaJual = (float) ($detail->harga_jual ?? 0);

            $newTipe = (string) $data['tipe_kompensasi'];
            $newQty = (int) $data['qty_request'];

            if (! empty($detail->parent_detail_id) && $newTipe !== 'refund') {
                throw ValidationException::withMessages([
                    'tipe_kompensasi' => 'Retur lanjutan (retur ke-2) hanya diperbolehkan kompensasi Refund.',
                ]);
            }

            if ($newTipe === $oldTipe && $newQty === $oldQtyRequest) {
                return [
                    'id' => $detail->id,
                    'berubah' => false,
                    'pesan' => 'Tidak ada perubahan data.',
                ];
            }

            // Stok global (dikunci)
            $stok = StockBarang::where('barang_id', $detail->barang_id)->lockForUpdate()->first();

            if ($newTipe === 'refund') {
                $newQtyBarang = 0;
                $newQtyRefund = $newQty;
            } else {
                // stok yang bisa dipakai = stok sekarang + yang sebelumnya diambil retur ini
                $tersedia = max(0, (int) ($stok->stok ?? 0) + $oldQtyBarang);
                $newQtyBarang = min($newQty, $tersedia);
                $newQtyRefund = $newQty - $newQtyBarang;
            }

            $newTotalRefund = round($newQtyRefund * $hargaJual, 2);
            $newJumlahRefund = ($newTipe === 'refund' || $newQtyRefund > 0) ? $hargaJual : 0.0;
            $newTotalHpp = round($newQty * $hpp, 2);
            $newTotalHppBarang = round($newQtyBarang * $hpp, 2);

            if ($newTipe === 'refund' && $newQtyRefund > 0 && $hargaJual < $hpp) {
                throw ValidationException::withMessages([
                    'harga_jual' => 'Data anomali: harga jual lebih kecil dari HPP untuk barang ini.',
                ]);
            }

            // ------------------------------------------------------------------
            // VALIDASI TRANSAKSI KASIR ASAL / PARENT RETUR
            // ------------------------------------------------------------------
            $kasirUpdates = [];
            if (! empty($detail->parent_detail_id)) {
                $parentDetail = $this->detailRepo->getModel()->lockForUpdate()->find($detail->parent_detail_id);
                if ($parentDetail) {
                    $sudahReturLain = $this->detailRepo->getQtyReturLanjutan((int) $parentDetail->id, (int) $detail->id);
                    $maks = max(0, (int) $parentDetail->qty_barang - $sudahReturLain);
                    if ($newQty > $maks) {
                        throw ValidationException::withMessages([
                            'qty_request' => "Qty melebihi sisa barang pengganti yang bisa diretur (maksimal {$maks}).",
                        ]);
                    }
                }
            } elseif (! empty($detail->transaksi_kasir_detail_id)) {
                $kasirList = $this->kasirRepo->findByDetailId($detail->transaksi_kasir_detail_id);
                $kasirItems = is_iterable($kasirList) ? $kasirList : array_filter([$kasirList]);

                foreach ($kasirItems as $kasir) {
                    $newReturQty = (int) ($kasir->retur_qty ?? 0) - $oldQtyRequest + $newQty;

                    if ($newReturQty > (int) $kasir->qty) {
                        $maks = (int) $kasir->qty - ((int) ($kasir->retur_qty ?? 0) - $oldQtyRequest);
                        throw ValidationException::withMessages([
                            'qty_request' => "Qty melebihi jumlah yang bisa diretur (maksimal {$maks}).",
                        ]);
                    }

                    $kasirUpdates[$kasir->id] = max(0, $newReturQty);
                }
            }

            // ------------------------------------------------------------------
            // FASE A - RENCANA STOK (hanya baca, belum ada yang ditulis)
            // ------------------------------------------------------------------
            $deltaBarang = $newQtyBarang - $oldQtyBarang;
            $nilaiDelta = 0.0;            // nilai (harga_beli) dari qty yang bergeser
            $batchSisaBaru = [];          // stock_barang_batch.id => qty_sisa baru
            $rowQtyBaru = [];             // retur_member_detail_batch.id => qty baru (0 = hapus)
            $rowTambah = [];              // stock_barang_batch.id => qty tambahan

            if ($deltaBarang > 0) {
                $butuh = $deltaBarang;

                foreach ($this->ambilBatchTersedia((int) $detail->barang_id, $tokoId) as $b) {
                    if ($butuh <= 0) {
                        break;
                    }
                    $ambil = min((int) $b->qty_sisa, $butuh);
                    if ($ambil <= 0) {
                        continue;
                    }

                    $batchSisaBaru[$b->id] = (int) $b->qty_sisa - $ambil;
                    $rowTambah[$b->id] = ($rowTambah[$b->id] ?? 0) + $ambil;
                    $nilaiDelta += $ambil * (float) ($b->harga_beli ?? 0);
                    $butuh -= $ambil;
                }

                if ($butuh > 0) {
                    throw ValidationException::withMessages([
                        'qty_barang' => 'Stok batch tidak cukup untuk kompensasi barang sejenis.',
                    ]);
                }
            } elseif ($deltaBarang < 0) {
                $lepas = -$deltaBarang;

                foreach ($detail->batch->sortByDesc('id') as $row) {
                    if ($lepas <= 0) {
                        break;
                    }
                    $ambil = min((int) $row->qty, $lepas);
                    if ($ambil <= 0) {
                        continue;
                    }

                    $b = StockBarangBatch::lockForUpdate()->find($row->stock_barang_batch_id);
                    if ($b) {
                        $batchSisaBaru[$b->id] = ((int) ($batchSisaBaru[$b->id] ?? $b->qty_sisa)) + $ambil;
                        $nilaiDelta -= $ambil * (float) ($b->harga_beli ?? 0);
                    }

                    $rowQtyBaru[$row->id] = (int) $row->qty - $ambil;
                    $lepas -= $ambil;
                }

                if ($lepas > 0) {
                    throw ValidationException::withMessages([
                        'qty_barang' => 'Rincian batch retur tidak sinkron dengan qty barang. Hubungi admin.',
                    ]);
                }
            }

            // ------------------------------------------------------------------
            // FASE B - STOK BULANAN (sebelum batch ditulis, supaya baris bulan
            // yang baru dibuat service mengambil snapshot batch yang masih lama)
            // ------------------------------------------------------------------
            if ($deltaBarang > 0) {
                $stockBulananService->tambahStokKeluar(
                    tokoId: $tokoId,
                    jenisBarangId: $jenisId,
                    qty: $deltaBarang,
                    nilaiAset: $nilaiDelta,
                    tanggal: $tglEfektif
                );
            } elseif ($deltaBarang < 0) {
                if ($isBulanLalu) {
                    // keluar bulan lalu tidak boleh dikurangi -> dicatat sebagai stok kembali (masuk) bulan ini
                    $stockBulananService->tambahStokMasuk(
                        tokoId: $tokoId,
                        jenisBarangId: $jenisId,
                        qty: abs($deltaBarang),
                        nilaiAset: abs($nilaiDelta),
                        tanggal: $tglEfektif
                    );
                } else {
                    $stockBulananService->kurangiStokKeluar(
                        tokoId: $tokoId,
                        jenisBarangId: $jenisId,
                        qty: abs($deltaBarang),
                        nilaiAset: abs($nilaiDelta),
                        tanggal: $tglEfektif
                    );
                }
            }

            // Rekap retur bulanan: hanya tipe 'barang' yang dicatat (sama seperti create())
            $oldReturQty = $oldTipe === 'barang' ? $oldQtyRequest : 0;
            $oldReturNilai = $oldTipe === 'barang' ? $oldTotalHpp : 0.0;
            $newReturQty = $newTipe === 'barang' ? $newQty : 0;
            $newReturNilai = $newTipe === 'barang' ? $newTotalHpp : 0.0;
            $deltaReturQty = $newReturQty - $oldReturQty;
            $deltaReturNilai = $newReturNilai - $oldReturNilai;

            if ($deltaReturQty > 0) {
                $stockBulananService->catatRetur(
                    tokoId: $tokoId,
                    jenisBarangId: $jenisId,
                    qty: $deltaReturQty,
                    nilaiRetur: $deltaReturNilai,
                    tanggal: $tglEfektif
                );
            } elseif ($deltaReturQty < 0) {
                $stockBulananService->rollbackRetur(
                    tokoId: $tokoId,
                    jenisBarangId: $jenisId,
                    qty: abs($deltaReturQty),
                    nilaiRetur: abs($deltaReturNilai),
                    tanggal: $tglEfektif
                );
            }

            // ------------------------------------------------------------------
            // FASE C - TULIS PERUBAHAN STOK
            // ------------------------------------------------------------------
            foreach ($batchSisaBaru as $batchId => $sisa) {
                $this->stokDetailRepo->update($batchId, ['qty_sisa' => $sisa]);
            }

            foreach ($rowQtyBaru as $rowId => $qtyBaru) {
                if ($qtyBaru > 0) {
                    $this->returMemberDetailBatchRepository->update($rowId, ['qty' => $qtyBaru]);
                } else {
                    $this->returMemberDetailBatchRepository->delete($rowId);
                }
            }

            foreach ($rowTambah as $batchId => $qtyTambah) {
                $existing = $detail->batch->firstWhere('stock_barang_batch_id', $batchId);

                if ($existing) {
                    $this->returMemberDetailBatchRepository->update($existing->id, [
                        'qty' => (int) $existing->qty + $qtyTambah,
                    ]);
                } else {
                    $this->returMemberDetailBatchRepository->create([
                        'retur_member_detail_id' => $detail->id,
                        'stock_barang_batch_id' => $batchId,
                        'qty' => $qtyTambah,
                    ]);
                }
            }

            if ($deltaBarang !== 0 && $stok) {
                $this->stokRepo->update($stok->id, ['stok' => (int) $stok->stok - $deltaBarang]);
            }

            $this->detailRepo->update($detail->id, [
                'tipe_kompensasi' => $newTipe,
                'qty_request' => $newQty,
                'qty_barang' => $newQtyBarang,
                'qty_refund' => $newQtyRefund,
                'jumlah_refund' => $newJumlahRefund,
                'total_refund' => $newTotalRefund,
                'total_hpp' => $newTotalHpp,
                'total_hpp_barang' => $newTotalHppBarang,
            ]);

            foreach ($kasirUpdates as $kasirId => $returQtyBaru) {
                $this->kasirRepo->update($kasirId, ['retur_qty' => $returQtyBaru]);
            }

            // ------------------------------------------------------------------
            // FASE D - KAS & LABA RUGI (hanya selisih, selalu di bulan efektif)
            // ------------------------------------------------------------------
            $efekLama = $this->efekKeuangan($oldTipe, $oldQtyRefund, $hargaJual, $hpp, $oldTotalRefund);
            $efekBaru = $this->efekKeuangan($newTipe, $newQtyRefund, $hargaJual, $hpp, $newTotalRefund);

            $deltaKas = round($efekBaru['kas'] - $efekLama['kas'], 2);
            $deltaMargin = round($efekBaru['margin'] - $efekLama['margin'], 2);
            $namaJenis = $barang->jenis->nama_jenis_barang ?? '';

            if ($deltaKas > 0) {
                KasService::out(
                    toko_id: $tokoId,
                    jenis_barang_id: $jenisId,
                    tipe_kas: 'kecil',
                    total_nominal: $deltaKas,
                    item: 'kecil',
                    kategori: 'Koreksi Retur Transaksi Kasir',
                    keterangan: 'Koreksi Retur '.$namaJenis,
                    sumber: $retur,
                    tanggal: $tglEfektif,
                    laba: false
                );
            } elseif ($deltaKas < 0) {
                KasService::in(
                    toko_id: $tokoId,
                    jenis_barang_id: $jenisId,
                    tipe_kas: 'kecil',
                    total_nominal: abs($deltaKas),
                    item: 'kecil',
                    kategori: 'Koreksi Retur Transaksi Kasir',
                    keterangan: 'Koreksi Retur '.$namaJenis,
                    sumber: $retur,
                    tanggal: $tglEfektif,
                    laba: false
                );
            }

            if ($deltaMargin != 0) {
                // Konvensi sama dengan delete(): tambahan margin = 'out', pengurangan = 'in'
                KasService::updateLabaRugi(
                    tokoId: $tokoId,
                    tahun: $tanggalEfektif->year,
                    bulan: $tanggalEfektif->month,
                    tipe: $deltaMargin > 0 ? 'out' : 'in',
                    nominal: abs($deltaMargin)
                );
            }

            // ------------------------------------------------------------------
            // LOG AKTIVITAS
            // ------------------------------------------------------------------
            $periodeAsal = $tanggalRetur->format('Y-m');
            $periodeKoreksi = $tanggalEfektif->format('Y-m');

            LogAktivitasGenerate::store(
                logName: 'Retur Member',
                subjectType: get_class($detail),
                subjectId: $detail->id,
                event: 'Edit Data',
                properties: [
                    'changes' => [
                        'old' => [
                            'tipe_kompensasi' => $oldTipe,
                            'qty_request' => $oldQtyRequest,
                            'qty_barang' => $oldQtyBarang,
                            'qty_refund' => $oldQtyRefund,
                            'total_refund' => $oldTotalRefund,
                        ],
                        'new' => [
                            'tipe_kompensasi' => $newTipe,
                            'qty_request' => $newQty,
                            'qty_barang' => $newQtyBarang,
                            'qty_refund' => $newQtyRefund,
                            'total_refund' => $newTotalRefund,
                            'delta_kas' => $deltaKas,
                            'delta_margin' => $deltaMargin,
                            'periode_asal' => $periodeAsal,
                            'periode_koreksi' => $periodeKoreksi,
                        ],
                    ],
                ],
                description: "Koreksi detail retur member #{$retur->id} (detail #{$detail->id}), barang: ".($barang->nama ?? '-'),
                userId: (int) $data['user_id'],
                message: (string) $data['message']
            );

            return [
                'id' => $detail->id,
                'berubah' => true,
                'tipe_kompensasi' => $newTipe,
                'qty_request' => $newQty,
                'qty_barang' => $newQtyBarang,
                'qty_refund' => $newQtyRefund,
                'periode_asal' => $periodeAsal,
                'periode_koreksi' => $periodeKoreksi,
                'lintas_periode' => $isBulanLalu,
            ];
        });
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            /** @var StockBulananService $stockBulananService */
            $stockBulananService = app(StockBulananService::class);

            $tokoId = (int) ($data['toko_id'] ?? 0);
            $tanggalStr = $this->normalizeTanggal($data['tanggal'] ?? now());

            $retur = $this->repository->create([
                'nota' => NotaGenerate::returMember($tokoId, $tanggalStr),
                'toko_id' => $tokoId ?: null,
                'member_id' => ($data['member_id'] ?? null) === 'guest' ? null : ($data['member_id'] ?? null),
                'status' => $data['status'] ?? 'draft',
                'tanggal' => $tanggalStr,
                'created_by' => $data['created_by'],
            ]);

            $kasGrouped = [];

            foreach ($data['items'] as $detail) {
                $isReturKedua = ! empty($detail['parent_detail_id']);

                if ($isReturKedua) {
                    $parentDetail = $this->detailRepo->getModel()
                        ->with(['retur', 'batch.stokDetail'])
                        ->lockForUpdate()
                        ->findOrFail((int) $detail['parent_detail_id']);

                    if (! empty($parentDetail->parent_detail_id)) {
                        throw ValidationException::withMessages([
                            'parent_detail_id' => 'Retur barang hanya dapat dilakukan ulang maksimal 1 kali (wajib refund).',
                        ]);
                    }

                    if ($this->resolveTipeKompensasi($parentDetail->toArray()) !== 'barang' || (int) $parentDetail->qty_barang <= 0) {
                        throw ValidationException::withMessages([
                            'parent_detail_id' => 'Item asal bukan retur penggantian barang.',
                        ]);
                    }

                    $sudahReturLanjutan = $this->detailRepo->getQtyReturLanjutan((int) $parentDetail->id);
                    $sisaBisaRetur = max(0, (int) $parentDetail->qty_barang - $sudahReturLanjutan);
                    $qtyRequest = (int) ($detail['qty_request'] ?? 0);

                    if ($qtyRequest <= 0 || $qtyRequest > $sisaBisaRetur) {
                        throw ValidationException::withMessages([
                            'qty_request' => "Qty retur lanjutan melebihi sisa barang pengganti (maksimal {$sisaBisaRetur}).",
                        ]);
                    }

                    // Paksa retur kedua menjadi refund agar tidak terjadi retur barang berantai
                    $tipeKompensasi = 'refund';
                    $qtyBarang = 0;
                    $qtyRefund = $qtyRequest;
                    $hargaJual = (float) ($parentDetail->harga_jual ?? $detail['harga_jual'] ?? 0);
                    $hpp = (float) ($parentDetail->hpp ?? $detail['hpp'] ?? 0);
                    $totalRefund = round($qtyRefund * $hargaJual, 2);
                    $nilaiRetur = round($qtyRequest * $hpp, 2);

                    $detail['parent_detail_id'] = $parentDetail->id;
                    $detail['transaksi_kasir_detail_id'] = $parentDetail->transaksi_kasir_detail_id;
                    $detail['barang_id'] = $parentDetail->barang_id;
                    $detail['supplier_id'] = $parentDetail->batch->first()?->stokDetail?->supplier_id ?? $parentDetail->supplier_id;
                    $detail['tipe_kompensasi'] = $tipeKompensasi;
                    $detail['qty_barang'] = 0;
                    $detail['qty_refund'] = $qtyRefund;
                    $detail['jumlah_refund'] = $hargaJual;
                    $detail['total_refund'] = $totalRefund;
                    $detail['harga_jual'] = $hargaJual;
                    $detail['hpp'] = $hpp;
                    $detail['total_hpp_barang'] = 0;
                } else {
                    $tipeKompensasi = $this->resolveTipeKompensasi($detail);
                    $qtyRequest = (int) ($detail['qty_request'] ?? 0);
                    $qtyBarang = (int) ($detail['qty_barang'] ?? 0);
                    $qtyRefund = (int) ($detail['qty_refund'] ?? 0);
                    $totalRefund = (float) ($detail['total_refund'] ?? 0);
                    $hargaJual = (float) ($detail['harga_jual'] ?? 0);
                    $hpp = (float) ($detail['hpp'] ?? 0);
                    $nilaiRetur = (float) ($detail['total_hpp'] ?? ($qtyRequest * $hpp));
                }

                $detail['tipe_kompensasi'] = $tipeKompensasi;
                $detail['retur_id'] = $retur->id;
                $detail['total_hpp'] = $nilaiRetur;

                if (! $isReturKedua && ! empty($detail['transaksi_kasir_detail_id'])) {
                    $kasirList = $this->kasirRepo->findByDetailId($detail['transaksi_kasir_detail_id']);
                    $kasirItems = is_iterable($kasirList) ? $kasirList : array_filter([$kasirList]);

                    foreach ($kasirItems as $kasir) {
                        $newRetureQty = ($kasir->retur_qty ?? 0) + $qtyRequest;

                        $this->kasirRepo->update($kasir->id, [
                            'retur_qty' => $newRetureQty,
                            'retur_by' => $data['created_by'],
                        ]);
                    }
                }

                $returDetail = $this->detailRepo->create($detail);

                $barang = Barang::with('jenis')->find($detail['barang_id']);

                // Kompensasi REFUND: tidak mengubah stock_barang_bulanan, hanya kas & margin laba rugi
                if ($tipeKompensasi === 'refund') {
                    if ($barang && $qtyRefund > 0 && $totalRefund > 0) {
                        $totalHargaJual = $hargaJual * $qtyRefund;
                        $totalHppRefund = $hpp * $qtyRefund;

                        if ($totalHargaJual < $totalHppRefund) {
                            throw ValidationException::withMessages([
                                'harga_jual' => "Data anomali: Total harga jual lebih kecil dari total HPP untuk barang ID {$detail['barang_id']}.",
                            ]);
                        }

                        $margin = $totalHargaJual - $totalHppRefund;
                        $jenisId = $barang->jenis_barang_id;

                        if (! isset($kasGrouped[$jenisId])) {
                            $kasGrouped[$jenisId] = [
                                'jenis_barang_id' => $jenisId,
                                'nama_jenis' => $barang->jenis->nama_jenis_barang ?? '',
                                'total_nominal' => 0,
                                'margin' => 0,
                            ];
                        }

                        $kasGrouped[$jenisId]['total_nominal'] += $totalRefund;
                        $kasGrouped[$jenisId]['margin'] += $margin;
                    }

                    continue;
                }

                // Kompensasi BARANG: proses pengeluaran stok/batch barang pengganti & rekap bulanan
                $totalNilaiKeluar = 0.0;

                if ($qtyBarang > 0) {
                    $stok = $this->stokRepo->findByBarangId($detail['barang_id']);
                    if (! $stok || $stok->stok < $qtyBarang) {
                        throw ValidationException::withMessages([
                            'qty_barang' => "Stok barang tidak mencukupi untuk barang ID {$detail['barang_id']}.",
                        ]);
                    }

                    $this->stokRepo->update($stok->id, [
                        'stok' => $stok->stok - $qtyBarang,
                    ]);

                    $qtyNeeded = $qtyBarang;
                    $stokDetails = $this->stokDetailRepo->findAvailableByBarangId($detail['barang_id'], $tokoId);

                    foreach ($stokDetails as $ds) {
                        if ($qtyNeeded <= 0) {
                            break;
                        }

                        if ($ds->qty_sisa >= $qtyNeeded) {
                            $this->stokDetailRepo->update($ds->id, [
                                'qty_sisa' => $ds->qty_sisa - $qtyNeeded,
                            ]);

                            $this->returMemberDetailBatchRepository->create([
                                'retur_member_detail_id' => $returDetail->id,
                                'stock_barang_batch_id' => $ds->id,
                                'qty' => $qtyNeeded,
                            ]);

                            $totalNilaiKeluar += (float) ($qtyNeeded * ($ds->harga_beli ?? 0));
                            $qtyNeeded = 0;
                        } else {
                            $usedQty = $ds->qty_sisa;
                            $this->stokDetailRepo->update($ds->id, [
                                'qty_sisa' => 0,
                            ]);

                            $this->returMemberDetailBatchRepository->create([
                                'retur_member_detail_id' => $returDetail->id,
                                'stock_barang_batch_id' => $ds->id,
                                'qty' => $usedQty,
                            ]);

                            $totalNilaiKeluar += (float) ($usedQty * ($ds->harga_beli ?? 0));
                            $qtyNeeded -= $usedQty;
                        }
                    }

                    if ($qtyNeeded > 0) {
                        throw ValidationException::withMessages([
                            'qty_sisa' => "Stok detail barang ID {$detail['barang_id']} tidak cukup. Sisa stok global sudah tidak valid.",
                        ]);
                    }

                    if ($barang && $tokoId > 0 && $barang->jenis_barang_id) {
                        $stockBulananService->tambahStokKeluar(
                            tokoId: $tokoId,
                            jenisBarangId: (int) $barang->jenis_barang_id,
                            qty: $qtyBarang,
                            nilaiAset: $totalNilaiKeluar,
                            tanggal: $tanggalStr
                        );
                    }
                }

                // Samakan valuasi aset retur dengan nilai batch barang pengganti yang keluar
                $nilaiReturAktual = ($qtyBarang > 0) ? $totalNilaiKeluar : $nilaiRetur;
                $hppAktual = ($qtyBarang > 0 && $qtyRequest > 0)
                    ? ($totalNilaiKeluar / $qtyRequest)
                    : $hpp;

                if ($nilaiReturAktual !== $nilaiRetur || $hppAktual !== $hpp) {
                    $this->detailRepo->update($returDetail->id, [
                        'hpp' => $hppAktual,
                        'total_hpp' => $nilaiReturAktual,
                    ]);
                }

                if ($barang && $tokoId > 0 && $barang->jenis_barang_id && $qtyRequest > 0) {
                    $stockBulananService->catatRetur(
                        tokoId: $tokoId,
                        jenisBarangId: (int) $barang->jenis_barang_id,
                        qty: $qtyRequest,
                        nilaiRetur: $nilaiReturAktual,
                        tanggal: $tanggalStr
                    );
                }
            }

            foreach ($kasGrouped as $group) {
                if ($group['total_nominal'] <= 0) {
                    continue;
                }

                KasService::out(
                    toko_id: $tokoId,
                    jenis_barang_id: $group['jenis_barang_id'],
                    tipe_kas: 'kecil',
                    total_nominal: $group['total_nominal'],
                    item: 'kecil',
                    kategori: 'Retur Transaksi Kasir',
                    keterangan: 'Retur '.$group['nama_jenis'],
                    sumber: $retur,
                    tanggal: $tanggalStr,
                    laba: false
                );

                if ($group['margin'] <= 0) {
                    continue;
                }

                $carbonDate = Carbon::parse($tanggalStr);
                KasService::updateLabaRugi(
                    tokoId: $tokoId,
                    tahun: $carbonDate->year,
                    bulan: $carbonDate->month,
                    tipe: 'out',
                    nominal: $group['margin']
                );
            }

            return $retur->load('detail.batch');
        });
    }

    public function getQRCode($filter)
    {
        $query = $this->kasirRepo->getQRCode($filter);

        $data = collect($query->items())->map(function ($item) {
            return [
                'id' => $item->id,
                'text' => "{$item->qrcode} => {$item->stockBarangBatch->stockBarang->barang->nama} ~ (Sisa: $item->qty_selisih)",
            ];
        });

        $returKeduaItems = $this->detailRepo->getReturKeduaQRCode($filter)->map(function ($detail) {
            $sisa = max(0, (int) $detail->qty_barang - (int) ($detail->qty_retur_lanjutan ?? 0));
            $qrcode = $detail->transaksiKasirDetail?->qrcode
                ?? "RETUR-#{$detail->id}";
            $nota = $detail->retur?->nota;
            $notaPrefix = $nota ? "{$nota} | " : '';
            $namaBarang = $detail->barang->nama ?? '-';

            return [
                'id' => "retur_{$detail->id}",
                'text' => "[RETUR KE-2 / REFUND] {$notaPrefix}{$qrcode} => {$namaBarang} ~ (Sisa: {$sisa})",
            ];
        });

        $merged = $data->concat($returKeduaItems)->values();

        return [
            'data' => $merged,
            'pagination' => $this->setPaginate($query),
        ];
    }

    public function getHargaBarang($filter)
    {
        $rawId = (string) ($filter->id ?? '');

        if (str_starts_with($rawId, 'retur_')) {
            $detailId = (int) substr($rawId, 6);
            $detail = $this->detailRepo->findReturKeduaById($detailId);

            if (! $detail) {
                return [
                    'data' => [],
                    'pagination' => null,
                ];
            }

            $sisa = max(0, (int) $detail->qty_barang - (int) ($detail->qty_retur_lanjutan ?? 0));
            $firstBatch = $detail->batch->first();
            $stokDetail = $firstBatch?->stokDetail;
            $qrcode = $detail->transaksiKasirDetail?->qrcode
                ?? "RETUR-#{$detail->id}";

            return [
                'data' => [[
                    'id' => $detail->transaksi_kasir_detail_id,
                    'row_key' => "retur_{$detail->id}",
                    'parent_detail_id' => $detail->id,
                    'is_retur_kedua' => true,
                    'qrcode' => $qrcode,
                    'supplier_id' => $stokDetail?->supplier_id ?? $detail->supplier_id,
                    'barang' => $detail->barang->nama ?? '-',
                    'barang_id' => $detail->barang_id,
                    'qty' => $sisa,
                    'qty_detail' => 0,
                    'qty_now' => 0,
                    'qty_retur' => $sisa,
                    'kompensasi' => 0,
                    'harga' => (float) ($detail->harga_jual ?? 0),
                    'hpp' => (float) ($detail->hpp ?? 0),
                    'stok_detail_id' => $firstBatch?->stock_barang_batch_id,
                ]],
                'pagination' => null,
            ];
        }

        $query = $this->kasirRepo->getHargaBarang($filter);

        $data = collect($query->items())->map(function ($item) {
            $stokDetailId = optional($item->stockBarangBatch)->id;
            $qtyNowDetail = optional($item->stockBarangBatch)->qty_sisa;
            $qtyStok = optional($item->stockBarangBatch->stockBarang)->stok;

            $returQty = $item->qty;

            if ($qtyNowDetail !== null && $qtyNowDetail < $returQty) {
                $kompensasi = $returQty - $qtyNowDetail;
            } else {
                $kompensasi = 0;
            }

            return [
                'id' => $item->id,
                'row_key' => (string) $item->id,
                'parent_detail_id' => null,
                'is_retur_kedua' => false,
                'qrcode' => $item->qrcode,
                'supplier_id' => $item->stockBarangBatch->supplier_id,
                'barang' => $item->stockBarangBatch->stockBarang->barang->nama,
                'barang_id' => $item->stockBarangBatch->stockBarang->barang->id,
                'qty' => $item->qty_selisih,
                'qty_detail' => $qtyNowDetail,
                'qty_now' => $qtyStok,
                'qty_retur' => $returQty,
                'kompensasi' => $kompensasi,
                'harga' => $item->nominal,
                'hpp' => $item->stockBarangBatch->harga_beli,
                'stok_detail_id' => $stokDetailId,
            ];
        });

        return [
            'data' => $data,
            'pagination' => $this->setPaginate($query),
        ];
    }

    public function update($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $existingRetur = $this->repository->findWithDetails($id);
            if (! $existingRetur) {
                throw new \Exception("Data retur member dengan ID {$id} tidak ditemukan.");
            }

            $newTanggalStr = isset($data['tanggal'])
                ? $this->normalizeTanggal($data['tanggal'])
                : $this->normalizeTanggal($existingRetur->tanggal);

            $retur = $this->repository->update($id, [
                'status' => $data['status'] ?? $existingRetur->status,
                'tanggal' => $newTanggalStr,
                'updated_by' => $data['updated_by'],
            ]);

            if (! empty($data['items'])) {
                foreach ($data['items'] as $detail) {
                    if (isset($detail['id'])) {
                        $this->detailRepo->update($detail['id'], $detail);
                    } else {
                        $detail['retur_id'] = $retur->id;
                        $this->detailRepo->create($detail);
                    }
                }
            }

            return $retur->load('detail.batch');
        });
    }

    public function delete($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            /** @var StockBulananService $stockBulananService */
            $stockBulananService = app(StockBulananService::class);

            $retur = $this->repository->findWithDetails($id);

            if (! $retur) {
                throw new \Exception("Data retur member dengan ID {$id} tidak ditemukan.");
            }

            $tokoId = (int) ($retur->toko_id ?? 0);
            $tanggalRetur = $this->normalizeTanggal($retur->tanggal);

            foreach ($retur->detail as $detail) {
                $barang = $detail->barang ?? Barang::with('jenis')->find($detail->barang_id);
                $tipeKompensasi = $this->resolveTipeKompensasi((array) $detail->toArray());

                // A. Rollback retur_qty dan retur_by pada transaksi kasir asal (hanya untuk retur pertama)
                if (empty($detail->parent_detail_id) && $detail->transaksi_kasir_detail_id) {
                    $kasirList = $this->kasirRepo->findByDetailId($detail->transaksi_kasir_detail_id);
                    $kasirItems = is_iterable($kasirList) ? $kasirList : array_filter([$kasirList]);

                    foreach ($kasirItems as $kasir) {
                        $newReturQty = max(0, ($kasir->retur_qty ?? 0) - ($detail->qty_request ?? 0));

                        $updateData = [
                            'retur_qty' => $newReturQty,
                        ];

                        if ($newReturQty === 0) {
                            $updateData['retur_by'] = null;
                        } else {
                            $lastActiveRetur = $this->detailRepo->getModel()::where('transaksi_kasir_detail_id', $detail->transaksi_kasir_detail_id)
                                ->where('retur_id', '!=', $retur->id)
                                ->whereHas('retur', function ($q) {
                                    $q->whereNull('deleted_at');
                                })
                                ->latest()
                                ->first();

                            if ($lastActiveRetur && isset($lastActiveRetur->retur->created_by)) {
                                $updateData['retur_by'] = $lastActiveRetur->retur->created_by;
                            }
                        }

                        $this->kasirRepo->update($kasir->id, $updateData);
                    }
                }

                // B. Rollback margin laba rugi jika item ini kompensasi refund
                if ($tipeKompensasi === 'refund') {
                    if (($detail->qty_refund ?? 0) > 0 && ($detail->total_refund ?? 0) > 0) {
                        $totalHargaJual = ($detail->harga_jual ?? 0) * $detail->qty_refund;
                        $totalHpp = ($detail->hpp ?? 0) * $detail->qty_refund;
                        $margin = $totalHargaJual - $totalHpp;

                        if ($margin > 0 && $tokoId > 0) {
                            $carbonDate = Carbon::parse($tanggalRetur);
                            KasService::updateLabaRugi(
                                tokoId: $tokoId,
                                tahun: $carbonDate->year,
                                bulan: $carbonDate->month,
                                tipe: 'in',
                                nominal: $margin
                            );
                        }
                    }

                    continue;
                }

                // C. Rollback barang pengganti (master stok, batch, dan rekap keluar bulanan)
                $qtyBarang = (int) ($detail->qty_barang ?? 0);
                if ($qtyBarang > 0) {
                    $stok = $this->stokRepo->findByBarangId($detail->barang_id);
                    if ($stok) {
                        $this->stokRepo->update($stok->id, [
                            'stok' => $stok->stok + $qtyBarang,
                        ]);
                    }

                    $totalNilaiKeluar = 0.0;
                    $hasBatch = false;

                    foreach ($detail->batch as $detailBatch) {
                        $hasBatch = true;
                        $batch = $this->stokDetailRepo->find($detailBatch->stock_barang_batch_id);
                        if ($batch) {
                            $this->stokDetailRepo->update($batch->id, [
                                'qty_sisa' => $batch->qty_sisa + $detailBatch->qty,
                            ]);
                            $totalNilaiKeluar += (float) ($detailBatch->qty * ($batch->harga_beli ?? 0));
                        }
                    }

                    if (! $hasBatch) {
                        $totalNilaiKeluar = (float) ($qtyBarang * ($detail->hpp ?? 0));
                    }

                    if ($barang && $barang->jenis_barang_id && $tokoId > 0) {
                        $stockBulananService->kurangiStokKeluar(
                            tokoId: $tokoId,
                            jenisBarangId: (int) $barang->jenis_barang_id,
                            qty: $qtyBarang,
                            nilaiAset: $totalNilaiKeluar,
                            tanggal: $tanggalRetur
                        );
                    }
                }

                // D. Rollback rekap retur bulanan untuk item kompensasi barang
                $qtyRequest = (int) ($detail->qty_request ?? 0);
                if ($barang && $barang->jenis_barang_id && $qtyRequest > 0 && $tokoId > 0) {
                    $nilaiRetur = (float) ($detail->total_hpp ?? ($qtyRequest * ($detail->hpp ?? 0)));

                    $stockBulananService->rollbackRetur(
                        tokoId: $tokoId,
                        jenisBarangId: (int) $barang->jenis_barang_id,
                        qty: $qtyRequest,
                        nilaiRetur: $nilaiRetur,
                        tanggal: $tanggalRetur
                    );
                }
            }

            // Rollback/Hapus Transaksi Kas terkait retur
            KasService::deleteRetur(
                sumberId: $retur->id,
                sumberType: get_class($retur),
                tanggal: $tanggalRetur,
                laba: false
            );

            return $this->repository->delete($retur, $data);
        });
    }

    private function resolveTipeKompensasi(array $detail): string
    {
        if (! empty($detail['tipe_kompensasi'])) {
            return (string) $detail['tipe_kompensasi'];
        }

        $qtyBarang = (int) ($detail['qty_barang'] ?? 0);
        $qtyRefund = (int) ($detail['qty_refund'] ?? 0);

        if ($qtyRefund > 0 && $qtyBarang <= 0) {
            return 'refund';
        }

        return 'barang';
    }

    private function normalizeTanggal($tanggal): string
    {
        if ($tanggal instanceof Carbon) {
            return $tanggal->toDateTimeString();
        }

        if (empty($tanggal)) {
            return Carbon::now()->toDateTimeString();
        }

        return Carbon::parse((string) $tanggal)->toDateTimeString();
    }

    private function efekKeuangan(string $tipe, int $qtyRefund, float $hargaJual, float $hpp, float $totalRefund): array
    {
        if ($tipe !== 'refund' || $qtyRefund <= 0 || $totalRefund <= 0) {
            return ['kas' => 0.0, 'margin' => 0.0];
        }

        return [
            'kas' => round($totalRefund, 2),
            'margin' => round(max(0, ($hargaJual - $hpp) * $qtyRefund), 2),
        ];
    }

    private function ambilBatchTersedia(int $barangId, int $tokoId)
    {
        return StockBarangBatch::whereHas('stockBarang', function ($q) use ($barangId) {
            $q->where('barang_id', $barangId);
        })
            ->where('qty_sisa', '>', 0)
            ->where('toko_id', $tokoId)
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc')
            ->lockForUpdate()
            ->get();
    }
}
