<?php

namespace App\Services\TransaksiBarang;

use App\Helpers\KasRekapHelper;
use App\Helpers\NotaGenerate;
use App\Helpers\QrGenerator;
use App\Helpers\RupiahGenerate;
use App\Models\Kas;
use App\Models\KasSaldoHistory;
use App\Models\KasTransaksi;
use App\Models\LabaRugi;
use App\Models\LabaRugiTahunan;
use App\Models\StockBarangBatch;
use App\Models\TransaksiKasir;
use App\Models\TransaksiKasirDetail;
use App\Models\TransaksiKasirHarian;
use App\Repositories\TransaksiBarang\TransaksiKasirDetailRepo;
use App\Repositories\TransaksiBarang\TransaksiKasirRepo;
use App\Traits\PaginateResponse;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class TransaksiKasirService
{
    use PaginateResponse;

    protected $repository;

    protected $repo2;

    protected TransaksiKasirCancelService $cancelService;

    public function __construct(
        TransaksiKasirRepo $repository,
        TransaksiKasirDetailRepo $repo2,
        ?TransaksiKasirCancelService $cancelService = null
    ) {
        $this->repository = $repository;
        $this->repo2 = $repo2;
        $this->cancelService = $cancelService ?? app(TransaksiKasirCancelService::class);
    }

    public function getAll($filter)
    {
        $result = $this->repository->getAll($filter);
        $transactions = $result['transactions'];

        // Ambil item baik dari paginator maupun collection biasa
        $items = $transactions instanceof LengthAwarePaginator ? $transactions->items() : $transactions;

        $data = collect($items)->map(function ($item) use ($filter) {
            $isDeleted = method_exists($item, 'trashed') ? $item->trashed() : ! is_null($item->deleted_at);

            // Untuk transaksi aktif: hanya hitung detail yang belum dihapus.
            // Untuk transaksi yang sudah dihapus: tetap tampilkan qty historisnya dari detail (ter-soft-delete).
            $totalQty = $item->details
                ? ($isDeleted
                    ? $item->details->sum('qty')
                    : $item->details->whereNull('deleted_at')->sum('qty'))
                : 0;

            $res = [
                'id' => $item->public_id,
                'toko_id' => $item->toko_id,
                'nota' => $item->nota,
                'member' => $item->member ? $item->member->nama : 'Guest',
                'qty' => (int) $totalQty,
                'nominal' => RupiahGenerate::build($item->total_nominal),
                'tanggal' => $item->tanggal ? $item->tanggal->format('d-m-Y H:i:s') : null,
                'created_at' => $item->created_at ?? null,
                'created_by' => $item->createdBy->nama ?? 'System',
                'kasir' => $item->karyawan->nama ?? ($item->createdBy->nama ?? 'System'),
                'is_deleted' => $isDeleted,
                'deleted_at' => $item->deleted_at ? $item->deleted_at->format('d-m-Y H:i:s') : null,
            ];

            if ($filter->role_id == 1) {
                $res['toko'] = $item->toko ? $item->toko->singkatan : 'Tidak Diketahui';
            }

            return $res;
        });

        // Validasi apakah $transactions adalah Paginator sebelum memanggil setPaginate()
        $pagination = $transactions instanceof LengthAwarePaginator
            ? $this->setPaginate($transactions)
            : null;

        return [
            'data' => [
                'item' => $data,
                'total' => $result['total'],
            ],
            'pagination' => $pagination,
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
            'pagination' => $this->setPaginate($query),
        ];
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {

            // Instantiate StockBulananService
            $stockBulananService = app(\App\Services\StockBulananService::class);

            $memberId = $data['member_id'] === 'guest'
                ? null
                : $data['member_id'];

            $header = $this->repository->create([
                'toko_id' => $data['toko_id'],
                'nota' => NotaGenerate::build($data['toko_id'], $data['tanggal']),
                'tanggal' => $data['tanggal'],
                'total_qty' => $data['total_qty'],
                'total_nominal' => $data['total_nominal'],
                'total_bayar' => $data['total_bayar'],
                'total_diskon' => $data['total_diskon'] ?? 0,
                'metode' => $data['metode'],
                'member_id' => $memberId,
                'created_by' => $data['created_by'],
                'karyawan_id' => $data['karyawan_id'],
            ]);

            $savedDetails = collect($data['details'])->flatMap(function ($detail) use ($header, $data) {

                $barangId = $detail['barang_id'];
                $qtyNeed = $detail['qty'];

                $batches = StockBarangBatch::whereHas('stockBarang', function ($q) use ($barangId) {
                    $q->where('barang_id', $barangId);
                })
                    ->where('qty_sisa', '>', 0)
                    ->where('toko_id', $data['toko_id'])
                    ->orderBy('created_at')
                    ->get();

                $totalAvailable = $batches->sum('qty_sisa');

                if ($totalAvailable < $qtyNeed) {
                    throw new \Exception("Stok tidak cukup untuk barang_id {$barangId}");
                }

                $results = collect();

                foreach ($batches as $batch) {

                    if ($qtyNeed <= 0) {
                        break;
                    }

                    $ambil = min($batch->qty_sisa, $qtyNeed);

                    $child = $this->repo2->create([
                        'qrcode' => QrGenerator::build('QR-TRX-'),
                        'transaksi_kasir_id' => $header->id,
                        'stock_barang_batch_id' => $batch->id,
                        'qty' => $ambil,
                        'hpp' => $batch->stockBarang->hpp_baru,
                        'hpp_batch' => $batch->hpp_baru,
                        'harga_beli' => $batch->harga_beli,
                        'nominal' => $detail['nominal'],
                        'subtotal' => $ambil * $detail['nominal'],
                    ]);

                    $child->load('stockBarangBatch.stockBarang.barang');

                    $jenisBarangId = $child->stockBarangBatch->stockBarang->barang->jenis_barang_id;

                    if (! $jenisBarangId) {
                        throw new \Exception('Jenis barang tidak ditemukan');
                    }

                    $child->jenis_barang_id = $jenisBarangId;

                    $batch->qty_sisa -= $ambil;
                    $batch->save();

                    $stockBarang = $batch->stockBarang;
                    $stockBarang->stok -= $ambil;
                    if ($stockBarang->stok < 0) {
                        $stockBarang->stok = 0;
                    }
                    $stockBarang->save();

                    $child->total_hpp = $ambil * $stockBarang->hpp_baru;
                    $child->total_harga_beli = $ambil * $batch->harga_beli;
                    $child->total_hpp_batch = $ambil * $batch->hpp_baru;

                    $results->push($child);

                    $qtyNeed -= $ambil;
                }

                return $results;
            });

            $grouped = $savedDetails->groupBy(fn ($d) => $d->jenis_barang_id);

            foreach ($grouped as $jenisId => $rows) {

                $kas = Kas::where('toko_id', $data['toko_id'])
                    ->where('jenis_barang_id', $jenisId)
                    ->where('tipe_kas', 'kecil')
                    ->first();

                if (! $kas) {
                    throw new \Exception("Kas kecil untuk jenis_barang_id {$jenisId} belum dibuat.");
                }

                $total_qty = $rows->sum('qty');
                $total_nominal = $rows->sum('subtotal');
                $total_hpp = $rows->sum('total_hpp');

                // Hasil dari harga_beli tiap batch (Nilai HPP/Aset)
                $total_beban = $rows->sum('total_hpp_batch');
                $total_harga_beli = $rows->sum('total_harga_beli');

                $rekap = TransaksiKasirHarian::firstOrNew([
                    'toko_id' => $header->toko_id,
                    'tanggal' => Carbon::parse($header->tanggal)->toDateString(),
                    'jenis_barang_id' => $jenisId,
                    'kas_id' => $kas->id,
                ]);

                if (! $rekap->exists) {
                    $rekap->kas_id = $kas->id;
                    $rekap->total_transaksi = 1;
                    $rekap->total_qty = $total_qty;
                    $rekap->total_nominal = $total_nominal;
                    $rekap->total_diskon = 0;
                    $rekap->total_bayar = $total_nominal;
                    $rekap->total_hpp = $total_hpp;
                    $rekap->total_hpp_batch = $total_beban;
                    $rekap->total_harga_beli = $total_harga_beli;
                } else {
                    $rekap->total_transaksi += 1;
                    $rekap->total_qty += $total_qty;
                    $rekap->total_nominal += $total_nominal;
                    $rekap->total_bayar += $total_nominal;
                    $rekap->total_hpp += $total_hpp;
                    $rekap->total_hpp_batch += $total_beban;
                    $rekap->total_harga_beli += $total_harga_beli;
                }

                $rekap->updated_by = $header->created_by;
                $rekap->save();

                KasRekapHelper::syncKasFromKasir(
                    toko_id: $header->toko_id,
                    jenis_barang_id: $jenisId,
                    kas_id: $kas->id,
                    tanggal: $header->tanggal,
                    pendapatan: $total_nominal,

                    // beban pakai harga_beli masing-masing batch
                    beban: $total_harga_beli,

                    sumber: $rekap
                );

                // =========================================================================
                // PENERAPAN STOCK BULANAN SERVICE (STOK KELUAR / OUT)
                // =========================================================================
                $stockBulananService->tambahStokKeluar(
                    tokoId: $header->toko_id,
                    jenisBarangId: $jenisId,
                    qty: $total_qty,
                    nilaiAset: $total_harga_beli,
                    tanggal: $header->tanggal
                );
            }

            return $header->load('details');
        });
    }

    public function detail(string $publicId): array
    {
        return $this->repository->detailByPublicId($publicId);
    }

    public function print(string $publicId): array
    {
        return $this->repository->print($publicId);
    }

    public function delete(string $publicId, array $data): bool
    {
        return DB::transaction(function () use ($publicId, $data) {

            $stockBulananService = app(\App\Services\StockBulananService::class);

            $header = TransaksiKasir::where('public_id', $publicId)->firstOrFail();

            $details = TransaksiKasirDetail::with(
                'stockBarangBatch.stockBarang.barang'
            )->where('transaksi_kasir_id', $header->id)->get();

            if ($details->isEmpty()) {
                return false;
            }

            $tokoId = $header->toko_id;
            $deletedBy = $data['deleted_by'] ?? null;

            // Waktu Eksekusi Pembatalan
            $now = Carbon::now();
            $todayStr = $now->toDateTimeString();

            // Tanggal Transaksi Asal
            $tanggalTrx = Carbon::parse($header->tanggal);
            // Cek apakah transaksi berasal dari bulan lalu (Sudah Tutup Buku)
            $isBulanLalu = $tanggalTrx->format('Y-m') < $now->format('Y-m');

            /**
             * 1. GROUP DETAIL BERDASARKAN JENIS BARANG
             */
            $grouped = $details->groupBy(function ($detail) {
                $jenisId = $detail->stockBarangBatch
                    ?->stockBarang
                    ?->barang
                    ?->jenis_barang_id;

                if (! $jenisId) {
                    throw new \Exception("Jenis barang tidak ditemukan untuk detail ID {$detail->id}");
                }

                return $jenisId;
            });

            /**
             * 2. PROSES PENYESUAIAN KAS & REKAP
             */
            foreach ($grouped as $jenisId => $rows) {

                $kas = Kas::where('toko_id', $tokoId)
                    ->where('jenis_barang_id', $jenisId)
                    ->where('tipe_kas', 'kecil')
                    ->first() ?? Kas::where('toko_id', $tokoId)->first();

                if (! $kas) {
                    throw new \Exception("Kas kecil untuk jenis_barang_id {$jenisId} belum dibuat.");
                }

                $total_qty = $rows->sum('qty');
                $total_nominal = $rows->sum('subtotal');
                $total_beban = $rows->sum('total_hpp_batch');
                $total_harga_beli = $rows->sum('total_harga_beli');

                if ($isBulanLalu) {
                    // =========================================================================
                    // OPSI A: TRANSAKSI BULAN LALU (TUTUP BUKU)
                    // TransaksiKasirHarian bulan lalu TIDAK SENTUH sama sekali.
                    // Catat transaksi penyesuaian (Retur/Void) pada bulan berjalan.
                    // =========================================================================
                    KasRekapHelper::syncKasFromKasirDelete(
                        toko_id: $tokoId,
                        jenis_barang_id: $jenisId,
                        kas_id: $kas->id,
                        tanggal: $todayStr,
                        totalJual: $total_nominal,
                        totalBeli: $total_harga_beli,
                        header: $header
                    );

                    $stockBulananService->kurangiStokKeluar(
                        tokoId: $tokoId,
                        jenisBarangId: $jenisId,
                        qty: $total_qty,
                        nilaiAset: $total_harga_beli,
                        tanggal: $todayStr // <-- Bulan Ini
                    );

                } else {
                    // =========================================================================
                    // OPSI B: TRANSAKSI BULAN INI (DIRECT REVERSE)
                    // Mengurangi TransaksiKasirHarian pada tanggal transaksi secara langsung.
                    // =========================================================================
                    $rekap = TransaksiKasirHarian::where([
                        'toko_id' => $tokoId,
                        'tanggal' => $tanggalTrx->toDateString(),
                        'jenis_barang_id' => $jenisId,
                        'kas_id' => $kas->id,
                    ])->first();

                    if ($rekap) {
                        $rekap->total_transaksi = max(0, $rekap->total_transaksi - 1);
                        $rekap->total_qty = max(0, $rekap->total_qty - $total_qty);
                        $rekap->total_nominal = max(0, $rekap->total_nominal - $total_nominal);
                        $rekap->total_bayar = max(0, $rekap->total_bayar - $total_nominal);
                        $rekap->total_hpp = max(0, $rekap->total_hpp - $rows->sum('total_hpp'));
                        $rekap->total_hpp_batch = max(0, $rekap->total_hpp_batch - $total_beban);
                        $rekap->total_harga_beli = max(0, $rekap->total_harga_beli - $total_harga_beli);
                        $rekap->updated_by = $deletedBy;
                        $rekap->save();

                        // Kurangi saldo Kas & Laba Rugi pada tanggal transaksi secara direct
                        KasRekapHelper::syncKasFromKasir(
                            toko_id: $tokoId,
                            jenis_barang_id: $jenisId,
                            kas_id: $kas->id,
                            tanggal: $tanggalTrx->toDateString(),
                            pendapatan: -$total_nominal,
                            beban: -$total_harga_beli,
                            sumber: $rekap
                        );
                    }

                    $stockBulananService->kurangiStokKeluar(
                        tokoId: $tokoId,
                        jenisBarangId: $jenisId,
                        qty: $total_qty,
                        nilaiAset: $total_harga_beli,
                        tanggal: $tanggalTrx->toDateString()
                    );
                }
            }

            /**
             * 3. RESTORE STOK FISIK BARANG & BATCH
             */
            foreach ($details as $detail) {
                $batch = $detail->stockBarangBatch;
                $barang = $batch->stockBarang;

                $batch->qty_sisa += $detail->qty;
                $batch->save();

                $barang->stok += $detail->qty;
                $barang->save();
            }

            /**
             * 4. SOFT DELETE DETAIL & HEADER
             */
            foreach ($details as $detail) {
                $detail->deleted_by = $deletedBy;
                $detail->save();
                $detail->delete();
            }

            $header->deleted_by = $deletedBy;
            $header->save();
            $header->delete();

            $this->cancelService->recordCancelBatch(
                header: $header,
                details: $details,
                deletedBy: $deletedBy,
                tanggalHapus: $now,
                tipeHapus: 'nota',
                keterangan: $data['message'] ?? null
            );

            return true;
        });
    }

    public function deleteDetail(int $detailId, array $data): array
    {
        return DB::transaction(function () use ($detailId, $data) {

            $stockBulananService = app(\App\Services\StockBulananService::class);

            // 1. Ambil detail beserta relasi ke barang
            $detail = TransaksiKasirDetail::with([
                'transaksiKasir',
                'stockBarangBatch.stockBarang.barang',
            ])->lockForUpdate()->find($detailId);

            if (! $detail) {
                throw new \Exception('Data detail transaksi tidak ditemukan.');
            }

            $header = $detail->transaksiKasir;
            if (! $header) {
                throw new \Exception('Data transaksi kasir tidak ditemukan.');
            }

            $tokoId = $header->toko_id;

            // Waktu Eksekusi Pembatalan
            $now = Carbon::now();
            $todayStr = $now->toDateTimeString();

            // Tanggal Transaksi Asal
            $tanggalTrx = Carbon::parse($header->tanggal);

            // Cek apakah transaksi berasal dari bulan lalu (Sudah Tutup Buku)
            $isBulanLalu = $tanggalTrx->format('Y-m') < $now->format('Y-m');

            $jenisId = $detail->stockBarangBatch?->stockBarang?->barang?->jenis_barang_id;
            if (! $jenisId) {
                throw new \Exception("Jenis barang tidak ditemukan untuk detail ID {$detail->id}");
            }

            // Hitung nilai/qty item
            $qtyTrx = $detail->qty;
            $nominalTrx = $detail->subtotal;
            $totalHppTrx = $detail->total_hpp ?? ($qtyTrx * ($detail->hpp ?? 0));
            $totalHppBatchTrx = $detail->total_hpp_batch ?? ($qtyTrx * ($detail->hpp_batch ?? 0));
            $hargaBeliTrx = $detail->total_harga_beli ?? ($qtyTrx * $detail->harga_beli);

            /**
             * 2. AMBIL DATA KAS TERKAIT
             */
            $kas = Kas::where('toko_id', $tokoId)
                ->where('jenis_barang_id', $jenisId)
                ->where('tipe_kas', 'kecil')
                ->first() ?? Kas::where('toko_id', $tokoId)->first();

            if (! $kas) {
                throw new \Exception("Kas kecil untuk jenis_barang_id {$jenisId} belum dibuat.");
            }

            // Cek sisa detail di header untuk menentukan apakah ini item terakhir
            $sisaDetailCount = TransaksiKasirDetail::where('transaksi_kasir_id', $header->id)->count();
            $isLastItem = ($sisaDetailCount <= 1);
            $deletedBy = $data['deleted_by'] ?? null;

            /**
             * 3. PROSES PENYESUAIAN KAS & REKAP
             */
            if ($isBulanLalu) {
                // =========================================================================
                // OPSI A: TRANSAKSI BULAN LALU (TUTUP BUKU)
                // TransaksiKasirHarian bulan lalu TIDAK SENTUH sama sekali.
                // Catat transaksi penyesuaian (Retur/Void) pada bulan berjalan.
                // =========================================================================
                KasRekapHelper::syncKasFromKasirDelete(
                    toko_id: $tokoId,
                    jenis_barang_id: $jenisId,
                    kas_id: $kas->id,
                    tanggal: $todayStr,
                    totalJual: $nominalTrx,
                    totalBeli: $hargaBeliTrx,
                    header: $header
                );

                $stockBulananService->kurangiStokKeluar(
                    tokoId: $tokoId,
                    jenisBarangId: $jenisId,
                    qty: $qtyTrx,
                    nilaiAset: $hargaBeliTrx,
                    tanggal: $todayStr
                );
            } else {
                // =========================================================================
                // OPSI B: TRANSAKSI BULAN INI (DIRECT REVERSE)
                // Mengurangi TransaksiKasirHarian pada tanggal transaksi secara langsung.
                // =========================================================================
                $rekap = TransaksiKasirHarian::where([
                    'toko_id' => $tokoId,
                    'tanggal' => $tanggalTrx->toDateString(),
                    'jenis_barang_id' => $jenisId,
                    'kas_id' => $kas->id,
                ])->first();

                if ($rekap) {
                    // Kurangi total transaksi jika item ini merupakan item terakhir dari header
                    if ($isLastItem) {
                        $rekap->total_transaksi = max(0, $rekap->total_transaksi - 1);
                    }

                    $rekap->total_qty = max(0, $rekap->total_qty - $qtyTrx);
                    $rekap->total_nominal = max(0, $rekap->total_nominal - $nominalTrx);
                    $rekap->total_bayar = max(0, $rekap->total_bayar - $nominalTrx);
                    $rekap->total_hpp = max(0, $rekap->total_hpp - $totalHppTrx);
                    $rekap->total_hpp_batch = max(0, $rekap->total_hpp_batch - $totalHppBatchTrx);
                    $rekap->total_harga_beli = max(0, $rekap->total_harga_beli - $hargaBeliTrx);
                    $rekap->updated_by = $deletedBy;
                    $rekap->save();

                    // Rollback saldo Kas & Laba Rugi pada tanggal transaksi
                    KasRekapHelper::syncKasFromKasir(
                        toko_id: $tokoId,
                        jenis_barang_id: $jenisId,
                        kas_id: $kas->id,
                        tanggal: $tanggalTrx->toDateString(),
                        pendapatan: -$nominalTrx,
                        beban: -$hargaBeliTrx,
                        sumber: $rekap
                    );
                }

                $stockBulananService->kurangiStokKeluar(
                    tokoId: $tokoId,
                    jenisBarangId: $jenisId,
                    qty: $qtyTrx,
                    nilaiAset: $hargaBeliTrx,
                    tanggal: $tanggalTrx->toDateString()
                );
            }

            /**
             * 4. RESTORE STOK FISIK BARANG & BATCH
             */
            $batch = $detail->stockBarangBatch;
            $barang = $batch->stockBarang;

            $batch->qty_sisa += $qtyTrx;
            $batch->save();

            $barang->stok += $qtyTrx;
            $barang->save();

            /**
             * 5. SOFT-DELETE DETAIL & UPDATE/DELETE HEADER
             */
            $detail->deleted_by = $deletedBy;
            $detail->save();
            $detail->delete();

            $this->cancelService->recordCancel(
                header: $header,
                detail: $detail,
                deletedBy: $deletedBy,
                tanggalHapus: $now,
                tipeHapus: 'detail',
                keterangan: $data['message'] ?? null
            );

            if ($isLastItem) {
                $header->deleted_by = $deletedBy;
                $header->save();
                $header->delete();

                return [
                    'status' => true,
                    'message' => 'Item detail dihapus dan pembatalan transaksi berhasil dicatat. Seluruh transaksi otomatis dihapus.',
                ];
            } else {
                $header->total_nominal = max(0, $header->total_nominal - $nominalTrx);
                $header->total_bayar = max(0, $header->total_bayar - $nominalTrx);
                $header->total_qty = max(0, $header->total_qty - $qtyTrx);
                $header->save();

                return [
                    'status' => true,
                    'message' => 'Item detail dihapus dan pembatalan transaksi berhasil dicatat. Nominal nota belanja diperbarui.',
                ];
            }
        });
    }

    public function deleteGroupedDetail(int $headerId, int $barangId, array $data): array
    {
        return DB::transaction(function () use ($headerId, $barangId, $data) {

            // 1. Kunci data header untuk mencegah race condition
            $header = TransaksiKasir::lockForUpdate()->find($headerId);
            if (! $header) {
                throw new \Exception('Data transaksi utama tidak ditemukan.');
            }

            // 2. Cari semua detail pecahan/batch yang memiliki barang_id terkait di nota ini
            $details = TransaksiKasirDetail::with(['stockBarangBatch.stockBarang.barang'])
                ->where('transaksi_kasir_id', $headerId)
                ->whereHas('stockBarangBatch.stockBarang', function ($query) use ($barangId) {
                    $query->where('barang_id', $barangId);
                })
                ->lockForUpdate()
                ->get();

            if ($details->isEmpty()) {
                throw new \Exception('Detail barang tidak ditemukan pada transaksi ini.');
            }

            $stockBulananService = app(\App\Services\StockBulananService::class);
            $tokoId = $header->toko_id;
            $now = Carbon::now();
            $todayStr = $now->toDateTimeString();
            $tanggal = Carbon::parse($header->tanggal);
            $isBulanLalu = $tanggal->format('Y-m') < $now->format('Y-m');

            // Ambil jenis_barang_id (diasumsikan satu jenis_barang untuk barang_id yang sama)
            $jenisId = $details->first()->stockBarangBatch->stockBarang->barang->jenis_barang_id ?? null;
            if (! $jenisId) {
                throw new \Exception('Jenis barang tidak ditemukan.');
            }

            $kas = Kas::where('toko_id', $tokoId)
                ->where('jenis_barang_id', $jenisId)
                ->where('tipe_kas', 'kecil')
                ->first() ?? Kas::where('toko_id', $tokoId)->first();

            if (! $kas) {
                throw new \Exception("Kas kecil untuk jenis_barang_id {$jenisId} belum dibuat.");
            }

            /**
             * =====================================================
             * HITUNG AKUMULASI DARI SEMUA BATCH BARANG YANG DIHAPUS
             * =====================================================
             */
            $nominalTrx = $details->sum('subtotal');
            $qtyTrx = $details->sum('qty');

            $hppTrx = $details->sum(function ($d) {
                return $d->qty * $d->hpp;
            });
            $hppBatchTrx = $details->sum(function ($d) {
                return $d->qty * $d->hpp_batch;
            });
            $hargaBeliTrx = $details->sum(function ($d) {
                return $d->qty * $d->harga_beli;
            });

            /**
             * =====================================================
             * ROLLBACK KAS, LABA RUGI, REKAP & STOK BULANAN
             * =====================================================
             */
            if ($isBulanLalu) {
                KasRekapHelper::syncKasFromKasirDelete(
                    toko_id: $tokoId,
                    jenis_barang_id: $jenisId,
                    kas_id: $kas->id,
                    tanggal: $todayStr,
                    totalJual: $nominalTrx,
                    totalBeli: $hargaBeliTrx,
                    header: $header
                );

                $stockBulananService->kurangiStokKeluar(
                    tokoId: $tokoId,
                    jenisBarangId: $jenisId,
                    qty: $qtyTrx,
                    nilaiAset: $hargaBeliTrx,
                    tanggal: $todayStr
                );
            } else {
                $rekap = TransaksiKasirHarian::where([
                    'toko_id' => $tokoId,
                    'tanggal' => $tanggal->toDateString(),
                    'jenis_barang_id' => $jenisId,
                    'kas_id' => $kas->id,
                ])->first();

                if ($rekap) {
                    $totalDetailNota = TransaksiKasirDetail::where('transaksi_kasir_id', $headerId)->count();

                    if ($details->count() === $totalDetailNota && $rekap->total_transaksi > 0) {
                        $rekap->total_transaksi -= 1;
                    }

                    $rekap->total_qty = max(0, $rekap->total_qty - $qtyTrx);
                    $rekap->total_nominal = max(0, $rekap->total_nominal - $nominalTrx);
                    $rekap->total_bayar = max(0, $rekap->total_bayar - $nominalTrx);
                    $rekap->total_hpp = max(0, $rekap->total_hpp - $hppTrx);
                    $rekap->total_hpp_batch = max(0, $rekap->total_hpp_batch - $hppBatchTrx);
                    $rekap->total_harga_beli = max(0, $rekap->total_harga_beli - $hargaBeliTrx);
                    $rekap->updated_by = $data['deleted_by'] ?? null;
                    $rekap->save();

                    KasRekapHelper::syncKasFromKasir(
                        toko_id: $tokoId,
                        jenis_barang_id: $jenisId,
                        kas_id: $kas->id,
                        tanggal: $tanggal->toDateString(),
                        pendapatan: -$nominalTrx,
                        beban: -$hargaBeliTrx,
                        sumber: $rekap
                    );
                }

                $stockBulananService->kurangiStokKeluar(
                    tokoId: $tokoId,
                    jenisBarangId: $jenisId,
                    qty: $qtyTrx,
                    nilaiAset: $hargaBeliTrx,
                    tanggal: $tanggal->toDateString()
                );
            }

            /**
             * =====================================================
             * ROLLBACK STOK PER MASING-MASING BATCH/PECAHAN
             * =====================================================
             */
            foreach ($details as $detail) {
                $batch = $detail->stockBarangBatch;
                $barang = $batch->stockBarang;

                // Kembalikan stok ke batch asal masing-masing
                $batch->qty_sisa += $detail->qty;
                $batch->save();

                // Kembalikan ke stok global barang
                $barang->stok += $detail->qty;
                $barang->save();

                // Soft-delete / Hard-delete item detail
                $detail->deleted_by = $data['deleted_by'] ?? null;
                $detail->save();
                $detail->delete();
            }

            $this->cancelService->recordCancelBatch(
                header: $header,
                details: $details,
                deletedBy: $data['deleted_by'] ?? null,
                tanggalHapus: $now,
                tipeHapus: 'detail',
                keterangan: $data['message'] ?? null
            );

            /**
             * =====================================================
             * MANIPULASI / DELETE HEADER NOTA
             * =====================================================
             */
            // Cek sisa item lain di nota setelah penghapusan di atas
            $sisaDetailCount = TransaksiKasirDetail::where('transaksi_kasir_id', $headerId)->count();

            if ($sisaDetailCount === 0) {
                // Jika barang ini habis dan tidak ada barang lain di nota ini, hapus nota utama
                $header->deleted_by = $data['deleted_by'] ?? null;
                $header->save();
                $header->delete();

                return [
                    'status' => true,
                    'message' => 'Barang berhasil dihapus. Karena tidak ada produk lain, nota transaksi otomatis dihapus.',
                ];
            } else {
                // Jika masih ada jenis barang lain di nota tersebut, update akumulasi header
                $header->total_qty = max(0, $header->total_qty - $qtyTrx);
                $header->total_nominal = max(0, $header->total_nominal - $nominalTrx);
                $header->total_bayar = max(0, $header->total_bayar - $nominalTrx);
                $header->save();

                return [
                    'status' => true,
                    'message' => 'Barang berhasil dihapus dari nota. Total tagihan nota diperbarui.',
                ];
            }
        });
    }

    public function count()
    {
        return $this->repository->count();
    }
}
