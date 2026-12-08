<?php

namespace App\Repositories\TransaksiBarang;

use App\Helpers\RupiahGenerate;
use App\Models\TransaksiKasirCancel;
use Illuminate\Support\Carbon;

class TransaksiKasirCancelRepo
{
    protected TransaksiKasirCancel $model;

    public function __construct(TransaksiKasirCancel $model)
    {
        $this->model = $model;
    }

    public function create(array $data): TransaksiKasirCancel
    {
        return $this->model->create($data);
    }

    public function getAll($filter): array
    {
        $query = $this->model->query()->with([
            'barang:id,nama',
            'toko:id,nama,singkatan',
            'member:id,nama',
            'deletedBy:id,nama',
        ]);

        if (! empty($filter->start_date) && ! empty($filter->end_date)) {
            $query->whereBetween('tanggal_hapus', [
                Carbon::parse($filter->start_date)->startOfDay(),
                Carbon::parse($filter->end_date)->endOfDay(),
            ]);
        }

        if (! empty($filter->toko_id)) {
            $query->where('toko_id', $filter->toko_id);
        }

        if (! empty($filter->nota)) {
            $query->where('nota', $filter->nota);
        }

        if (! empty($filter->status_cancel)) {
            $query->where('status_cancel', $filter->status_cancel);
        }

        if (! empty($filter->search)) {
            $search = trim($filter->search);

            $query->where(function ($q) use ($search) {
                $q->where('nota', 'like', '%'.$search.'%')
                    ->orWhere('status_cancel', 'like', '%'.$search.'%')
                    ->orWhereHas('barang', function ($qBarang) use ($search) {
                        $qBarang->withTrashed()->where('nama', 'like', '%'.$search.'%');
                    })
                    ->orWhereHas('member', function ($qMember) use ($search) {
                        $qMember->withTrashed()->where('nama', 'like', '%'.$search.'%');
                    })
                    ->orWhereHas('toko', function ($qToko) use ($search) {
                        $qToko->withTrashed()
                            ->where('nama', 'like', '%'.$search.'%')
                            ->orWhere('singkatan', 'like', '%'.$search.'%');
                    })
                    ->orWhereHas('deletedBy', function ($qUser) use ($search) {
                        $qUser->withTrashed()->where('nama', 'like', '%'.$search.'%');
                    });
            });
        }

        $totalQty = (clone $query)->sum('qty');
        $totalNominal = (clone $query)->sum('nominal');

        $records = ! empty($filter->limit)
            ? $query->orderByDesc('id')->paginate($filter->limit)
            : $query->orderByDesc('id')->get();

        return [
            'records' => $records,
            'total_qty' => (int) $totalQty,
            'total_nominal' => RupiahGenerate::build($totalNominal),
        ];
    }
}
