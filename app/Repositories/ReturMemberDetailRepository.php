<?php

namespace App\Repositories;

use App\Models\ReturMemberDetail;

class ReturMemberDetailRepository
{
    protected $model;

    public function __construct(ReturMemberDetail $model)
    {
        $this->model = $model;
    }

    public function getModel()
    {
        return $this->model;
    }

    public function getById($id)
    {
        return $this->model->where('id', $id)->get();
    }

    public function find($id)
    {
        return $this->model->where('id', $id)->first();
    }

    public function getAll($filter)
    {
        $query = $this->model->query()->with('barang:id,nama', 'supplier:id,nama', 'batch.stokDetail');

        if (!empty($filter->start_date) && !empty($filter->end_date)) {
            $query->whereBetween('tanggal', [$filter->start_date, $filter->end_date]);
        }

        if (!empty($filter->supplier_id)) {
            $query->where('supplier_id', $filter->supplier_id);
        }

        if (!empty($filter->id)) {
            $query->where('retur_id', $filter->id);
        }

        $query->orderByDesc('id');

        return !empty($filter->limit)
            ? $query->paginate($filter->limit)
            : $query->get();
    }

    public function getDetail($id)
    {
        return $this->model::with([
            'detailKasir'
        ])->where('id', $id)->first();
    }

    public function getDistinctSuppliers($filter)
    {
        if (empty($filter->toko_id)) {
            throw new \Exception("toko_id wajib diisi");
        }

        $query = $this->model->with('supplier:id,nama,telepon')
            ->selectRaw("
            supplier_id,
            SUM(qty_request - COALESCE(qty_ke_supplier,0)) as total_item_retur
        ")
            ->whereRaw("
            qty_request > COALESCE(qty_ke_supplier,0)
        ")
            ->whereHas('retur', function ($q) use ($filter) {
                $q->where('toko_id', $filter->toko_id);
            })
            ->groupBy('supplier_id');

        if (!empty($filter->search)) {
            $search = $filter->search;
            $query->whereHas('supplier', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('telepon', 'like', "%{$search}%");
            });
        }

        $result = $query->paginate($filter->limit ?? 10);

        $result->getCollection()->transform(function ($item) {
            return (object) [
                'id'               => $item->supplier->id ?? null,
                'nama'             => $item->supplier->nama ?? null,
                'telepon'          => $item->supplier->telepon ?? null,
                'total_item_retur' => (int) ($item->total_item_retur ?? 0),
            ];
        });

        return $result;
    }

    public function getHargaBarang($filter)
    {
        if (empty($filter->toko_id)) {
            throw new \Exception("toko_id wajib diisi");
        }

        $query = $this->model::with([
            'supplier:id,nama,telepon',
            'barang:id,nama',
            'transaksiKasirDetail:id,stock_barang_batch_id,qrcode',
        ])
            ->select(
                'id',
                'transaksi_kasir_detail_id',
                'supplier_id',
                'barang_id',
                'qty_request',
                'qty_barang',
                'qty_ke_supplier',
                'hpp',
                'harga_jual',
                'created_at'
            )
            ->selectRaw('(qty_request - COALESCE(qty_ke_supplier,0)) as qty')
            ->where('supplier_id', $filter->id)
            ->whereRaw('(qty_request - COALESCE(qty_ke_supplier,0)) > 0')

            // ✅ FILTER TOKO
            ->whereHas('retur', function ($q) use ($filter) {
                $q->where('toko_id', $filter->toko_id);
            })

            // ✅ GROUP BY SEMUA KOLOM (biar aman)
            ->groupBy(
                'id',
                'transaksi_kasir_detail_id',
                'supplier_id',
                'barang_id',
                'qty_request',
                'qty_barang',
                'qty_ke_supplier',
                'hpp',
                'harga_jual',
                'created_at'
            );

        return !empty($filter->limit)
            ? $query->orderByDesc('id')->paginate($filter->limit)
            : $query->orderByDesc('id')->get();
    }

    public function sumHppBarang()
    {
        return (float) $this->model
            ->selectRaw('SUM(total_hpp) as total')
            ->value('total');
    }

    public function sumRefund()
    {
        return (float) $this->model
            ->selectRaw('SUM(total_refund) as total')
            ->value('total');
    }

    public function getByReturId($returId)
    {
        return $this->model
            ->where('retur_id', $returId)
            ->with(['barang'])
            ->get();
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $detail = $this->model->findOrFail($id);
        $detail->update($data);
        return $detail;
    }

    public function delete($id)
    {
        $detail = $this->model->findOrFail($id);
        return $detail->delete();
    }

    /**
     * Ambil daftar detail retur barang pertama yang masih bisa diretur kedua (diarahkan ke refund).
     */
    public function getReturKeduaQRCode($filter)
    {
        $query = $this->model->with([
            'retur:id,nota,member_id,toko_id',
            'barang:id,nama',
            'transaksiKasirDetail:id,qrcode',
            'batch.stokDetail:id,qrcode',
        ])
            ->whereNull('parent_detail_id')
            ->where('tipe_kompensasi', 'barang')
            ->where('qty_barang', '>', 0)
            ->whereHas('retur', function ($q) use ($filter) {
                $q->whereNull('deleted_at');

                if (isset($filter->member_id) && $filter->member_id !== '') {
                    if ($filter->member_id === 'guest' || $filter->member_id === '0' || $filter->member_id === 0) {
                        $q->whereNull('member_id');
                    } else {
                        $q->where('member_id', (string) $filter->member_id);
                    }
                }
            })
            ->withSum(['returLanjutan as qty_retur_lanjutan' => function ($q) {
                $q->whereHas('retur', fn ($qr) => $qr->whereNull('deleted_at'));
            }], 'qty_request');

        if (!empty($filter->search)) {
            $search = $filter->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('retur', fn ($qr) => $qr->where('nota', 'like', "%{$search}%"))
                    ->orWhereHas('transaksiKasirDetail', fn ($qk) => $qk->where('qrcode', 'like', "%{$search}%"))
                    ->orWhereHas('batch.stokDetail', fn ($qb) => $qb->where('qrcode', 'like', "%{$search}%"))
                    ->orWhereHas('barang', fn ($qbr) => $qbr->where('nama', 'like', "%{$search}%"));
            });
        }

        return $query->orderByDesc('id')->get()->filter(function ($item) {
            $sudah = (int) ($item->qty_retur_lanjutan ?? 0);
            return ((int) $item->qty_barang - $sudah) > 0;
        })->values();
    }

    /**
     * Ambil satu detail retur barang pertama beserta sisa qty yang bisa diretur ulang.
     */
    public function findReturKeduaById(int $detailId)
    {
        return $this->model->with([
            'retur:id,nota,member_id,toko_id',
            'barang:id,nama',
            'transaksiKasirDetail:id,qrcode,stock_barang_batch_id',
            'batch.stokDetail:id,qrcode,supplier_id,harga_beli',
        ])
            ->withSum(['returLanjutan as qty_retur_lanjutan' => function ($q) {
                $q->whereHas('retur', fn ($qr) => $qr->whereNull('deleted_at'));
            }], 'qty_request')
            ->find($detailId);
    }

    public function getQtyReturLanjutan(int $parentDetailId, ?int $excludeDetailId = null): int
    {
        return (int) $this->model->where('parent_detail_id', $parentDetailId)
            ->when($excludeDetailId, fn ($q) => $q->where('id', '!=', $excludeDetailId))
            ->whereHas('retur', fn ($q) => $q->whereNull('deleted_at'))
            ->sum('qty_request');
    }
}
