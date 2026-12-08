<?php

namespace App\Services\TransaksiBarang;

use App\Helpers\RupiahGenerate;
use App\Models\TransaksiKasir;
use App\Models\TransaksiKasirCancel;
use App\Models\TransaksiKasirDetail;
use App\Repositories\TransaksiBarang\TransaksiKasirCancelRepo;
use App\Traits\PaginateResponse;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;

class TransaksiKasirCancelService
{
    use PaginateResponse;

    protected TransaksiKasirCancelRepo $repository;

    public function __construct(TransaksiKasirCancelRepo $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Catat satu detail transaksi kasir yang dibatalkan/dihapus.
     */
    public function recordCancel(
        TransaksiKasir $header,
        TransaksiKasirDetail $detail,
        ?int $deletedBy,
        Carbon $tanggalHapus,
        string $tipeHapus = 'detail',
        ?string $keterangan = null
    ): TransaksiKasirCancel {
        $detail->loadMissing('stockBarangBatch.stockBarang');

        $barangId = $detail->stockBarangBatch?->stockBarang?->barang_id;
        if (! $barangId) {
            throw new \Exception("Barang tidak ditemukan untuk detail ID {$detail->id}");
        }

        $tanggalTransaksi = Carbon::parse($header->tanggal);
        $statusCancel = TransaksiKasirCancel::hitungStatusCancel($tanggalTransaksi, $tanggalHapus);

        return $this->repository->create([
            'transaksi_kasir_id' => $header->id,
            'transaksi_kasir_detail_id' => $detail->id,
            'toko_id' => $header->toko_id,
            'barang_id' => $barangId,
            'member_id' => $header->member_id,
            'deleted_by' => $deletedBy,
            'nota' => $header->nota,
            'qty' => (int) $detail->qty,
            'nominal' => (float) ($detail->subtotal ?? 0),
            'tanggal_transaksi' => $tanggalTransaksi->toDateTimeString(),
            'tanggal_hapus' => $tanggalHapus->toDateTimeString(),
            'status_cancel' => $statusCancel,
            'tipe_hapus' => $tipeHapus,
            'keterangan' => $keterangan,
        ]);
    }

    /**
     * Catat banyak detail transaksi kasir yang dibatalkan/dihapus sekaligus.
     */
    public function recordCancelBatch(
        TransaksiKasir $header,
        iterable $details,
        ?int $deletedBy,
        Carbon $tanggalHapus,
        string $tipeHapus = 'nota',
        ?string $keterangan = null
    ): void {
        foreach ($details as $detail) {
            $this->recordCancel(
                header: $header,
                detail: $detail,
                deletedBy: $deletedBy,
                tanggalHapus: $tanggalHapus,
                tipeHapus: $tipeHapus,
                keterangan: $keterangan
            );
        }
    }

    /**
     * Ambil daftar data cancel nota / detail untuk tabel.
     */
    public function getAll($filter): array
    {
        $result = $this->repository->getAll($filter);
        $records = $result['records'];

        $items = $records instanceof LengthAwarePaginator ? $records->items() : $records;

        $data = collect($items)->map(function (TransaksiKasirCancel $item) {
            $dihapusOleh = $item->deletedBy->nama ?? 'System';
            $tanggalHapus = $item->tanggal_hapus ? $item->tanggal_hapus->format('d-m-Y H:i:s') : null;

            return [
                'id' => $item->id,
                'nama_barang' => $item->barang->nama ?? '-',
                'toko' => $item->toko->singkatan ?? $item->toko->nama ?? 'Tidak Diketahui',
                'qty' => (int) $item->qty,
                'nominal' => RupiahGenerate::build($item->nominal ?? 0),
                'nota' => $item->nota,
                'tanggal_transaksi' => $item->tanggal_transaksi ? $item->tanggal_transaksi->format('d-m-Y H:i:s') : null,
                'member' => $item->member ? $item->member->nama : 'Guest',
                'informasi' => [
                    'dihapus_oleh' => $dihapusOleh,
                    'tanggal_hapus' => $tanggalHapus,
                ],
                'dihapus_oleh' => $dihapusOleh,
                'tanggal_hapus' => $tanggalHapus,
                'status_cancel' => $item->status_cancel,
                'tipe_hapus' => $item->tipe_hapus,
                'keterangan' => $item->keterangan,
            ];
        });

        $pagination = $records instanceof LengthAwarePaginator
            ? $this->setPaginate($records)
            : null;

        return [
            'data' => [
                'item' => $data,
                'total_qty' => $result['total_qty'],
                'total_nominal' => $result['total_nominal'],
            ],
            'pagination' => $pagination,
        ];
    }
}
