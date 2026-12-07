<?php

namespace App\Repositories;

use App\Models\ReturMemberDetail;
use App\Models\ReturSupplier;
use Carbon\Carbon;

class ReturRepository
{
    /**
     * Mengambil data retur member dan supplier
     *
     * @param  mixed  $tokoId  ID Toko (jika null/kosong, data dari semua toko akan ditarik)
     */
    public function getReturData(int $month, int $year, $tokoId = null): array
    {
        $isFilteredByToko = ! empty($tokoId) && strtolower((string) $tokoId) !== 'all';
        $endDate = Carbon::create($year, $month, 1)->endOfMonth()->toDateTimeString();

        // 1. Stok Retur Member (Belum dikirim ke supplier per $endDate)
        $returMemberQuery = ReturMemberDetail::whereHas('retur', function ($q) use ($tokoId, $isFilteredByToko, $endDate) {
            $q->where('tanggal', '<=', $endDate);
            if ($isFilteredByToko) {
                $q->where('toko_id', $tokoId);
            }
        });

        $subQueryKeSupplier = 'COALESCE((
            SELECT SUM(rsd.qty)
            FROM retur_supplier_detail rsd
            INNER JOIN retur_supplier rs ON rs.id = rsd.retur_supplier_id
            WHERE rsd.retur_member_detail_id = retur_member_detail.id
              AND rs.deleted_at IS NULL
              AND rs.tanggal <= ?
        ), 0)';

        $returMember = $returMemberQuery
            ->selectRaw("
                COALESCE(SUM(
                    CASE
                        WHEN qty_request > 0 THEN
                            (GREATEST(qty_request - {$subQueryKeSupplier}, 0) / qty_request) * COALESCE(NULLIF(total_hpp, 0), qty_request * hpp)
                        ELSE 0
                    END
                ), 0) as total_hpp,
                COALESCE(SUM(GREATEST(qty_request - {$subQueryKeSupplier}, 0)), 0) as total_qty
            ", [$endDate, $endDate])
            ->first();

        // 2. Stok Proses Retur Supplier (Masih proses per $endDate: tanggal <= $endDate dan belum diverifikasi per $endDate)
        $returSupplierQuery = ReturSupplier::query()
            ->where('tanggal', '<=', $endDate)
            ->where(function ($q) use ($endDate) {
                $q->where(function ($sub) {
                    $sub->where('status', 'proses')
                        ->whereNull('verify_date');
                })->orWhere('verify_date', '>', $endDate);
            })
            ->when($isFilteredByToko, function ($query) use ($tokoId) {
                $query->where('toko_id', $tokoId);
            });

        $returSupplier = $returSupplierQuery
            ->selectRaw('
                SUM(total_hpp) as total_hpp,
                SUM(qty) as total_qty
            ')
            ->first();

        $totalReturMember = (int) ($returMember->total_hpp ?? 0);
        $totalReturSupplier = (int) ($returSupplier->total_hpp ?? 0);
        $stockReturMember = (int) ($returMember->total_qty ?? 0);
        $stockReturSupplier = (int) ($returSupplier->total_qty ?? 0);

        return [
            'total_retur' => $totalReturMember + $totalReturSupplier,
            'total_stock' => $stockReturMember + $stockReturSupplier,
            'stock_retur_member' => $stockReturMember,
            'stock_retur_suplier' => $stockReturSupplier,
            'retur_member' => $totalReturMember,
            'retur_suplier' => $totalReturSupplier,
        ];
    }
}
