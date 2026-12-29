<?php

namespace App\Repositories\TransaksiBarang;

use App\Helpers\RupiahGenerate;
use App\Models\PembelianBarang;
use App\Models\PembelianBarangDetail;
use Illuminate\Support\Carbon;

class PembelianBarangRepo
{
    protected $model;

    public function __construct(PembelianBarang $model)
    {
        $this->model = $model;
    }

    protected function resolveDateRange($filter): array
    {
        if (! empty($filter->start_date) && ! empty($filter->end_date)) {
            return [
                Carbon::parse($filter->start_date)->startOfDay(),
                Carbon::parse($filter->end_date)->endOfDay(),
            ];
        }

        return [
            Carbon::now()->startOfMonth(),
            Carbon::now()->endOfMonth(),
        ];
    }

    public function sumNominal($filter)
    {
        [$startDate, $endDate] = $this->resolveDateRange($filter);

        $query = PembelianBarang::query()
            ->whereBetween('pembelian_barang.tanggal', [$startDate, $endDate])
            ->where('pembelian_barang.status', 'success')
            ->join('pembelian_barang_detail', 'pembelian_barang_detail.pembelian_barang_id', '=', 'pembelian_barang.id');

        if (! empty($filter->toko_id)) {
            $query->where('pembelian_barang.toko_id', $filter->toko_id);
        }

        if (! empty($filter->nota)) {
            $query->where('pembelian_barang.nota', $filter->nota);
        }

        if (! empty($filter->search)) {
            $query->where(function ($q) use ($filter) {
                $q->where('pembelian_barang.nota', 'like', '%'.$filter->search.'%')
                    ->orWhereHas('detail.barang', function ($q2) use ($filter) {
                        $q2->where('nama', 'like', '%'.$filter->search.'%');
                    });
            });
        }

        $totals = $query
            ->selectRaw('COALESCE(SUM(pembelian_barang_detail.qty), 0) as qty, COALESCE(SUM(pembelian_barang_detail.harga_beli * pembelian_barang_detail.qty), 0) as nominal')
            ->first();

        return [
            'qty' => (int) ($totals->qty ?? 0),
            'nominal' => RupiahGenerate::build($totals->nominal ?? 0),
        ];
    }

    public function getAll($filter)
    {
        [$startDate, $endDate] = $this->resolveDateRange($filter);

        $query = $this->model->newQuery()
            ->with([
                'supplier:id,nama',
                'kas:id,toko_id,jenis_barang_id,tipe_kas',
            ])
            ->whereBetween('tanggal', [$startDate, $endDate]);

        if (! empty($filter->search)) {
            $query->where(function ($q) use ($filter) {
                // Search di kolom utama
                $q->where('nota', 'like', '%'.$filter->search.'%');

                // Search di relasi detail -> barang -> nama
                $q->orWhereHas('detail.barang', function ($q2) use ($filter) {
                    $q2->where('nama', 'like', '%'.$filter->search.'%');
                });
            });
        }

        if (! empty($filter->toko_id)) {
            $query->where('toko_id', $filter->toko_id);
        }

        if (! empty($filter->nota)) {
            $query->where('nota', $filter->nota);
        }

        return ! empty($filter->limit)
            ? $query->orderByDesc('id')->paginate($filter->limit)
            : $query->orderByDesc('id')->get();
    }

    public function getDetail($filter)
    {
        return $this->model->with([
            'detail.barang',
            'temp.barang',
            'supplier',
            'tokoGroup',
            'kas',
        ])->find($filter->id);
    }

    public function getNota($limit = 10, $search = null)
    {
        $query = $this->model::select('id', 'nota', 'created_at')
            ->orderByDesc('created_at');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nota', 'like', '%'.$search.'%');
            });
        }

        return $query->paginate($limit);
    }

    public function create(array $data)
    {
        return $this->model::create($data);
    }

    public function update($id, array $data)
    {
        $item = $this->model::find($id);
        if ($item) {
            $item->update($data);
        }

        return $item;
    }

    public function delete($id, $data)
    {
        $item = $this->model::find($id);
        if ($item) {
            $item->update($data);
        }

        return $item ? $item->delete() : false;
    }

    public function count()
    {
        return $this->model::count();
    }

    public function getLaporan($filter)
    {
        $query = $this->model->newQuery()
            ->with('supplier')
            ->selectRaw('supplier_id, SUM(qty) as total_qty, SUM(total) as total_nominal, COUNT(*) as total_transaksi')
            ->groupBy('supplier_id');

        if (! empty($filter->search)) {
            $query->whereHas('supplier', function ($q) use ($filter) {
                $q->where('nama', 'like', '%'.$filter->search.'%');
            });
        }

        // Default ke Hari Ini jika filter tanggal kosong
        if (! empty($filter->start_date) && ! empty($filter->end_date)) {
            $query->whereBetween('tanggal', [$filter->start_date, $filter->end_date]);
        } else {
            $query->whereDate('tanggal', Carbon::today());
        }

        return ! empty($filter->limit)
            ? $query->orderByDesc('supplier_id')->paginate($filter->limit)
            : $query->orderByDesc('supplier_id')->get();
    }
}
