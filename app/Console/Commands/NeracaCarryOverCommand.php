<?php

namespace App\Console\Commands;

use App\Models\Kas;
use App\Models\KasSaldoHistory;
use App\Models\StockBarangBulanan;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class NeracaCarryOverCommand extends Command
{
    protected $signature = 'neraca:carry-over
        {--month= : Bulan target (1-12), default bulan ini}
        {--year= : Tahun target, default tahun ini}
        {--toko= : ID toko tertentu (opsional)}';

    protected $description = 'Inisialisasi carry-over StockBarangBulanan dan KasSaldoHistory dari bulan sebelumnya ke bulan target';

    public function handle(): int
    {
        $now = Carbon::now();
        $month = (int) ($this->option('month') ?: $now->month);
        $year = (int) ($this->option('year') ?: $now->year);
        $tokoFilter = $this->option('toko');

        $targetDate = Carbon::create($year, $month, 1);
        $prevDate = $targetDate->copy()->subMonth();
        $prevMonth = (int) $prevDate->month;
        $prevYear = (int) $prevDate->year;

        $this->info("Menjalankan carry-over Neraca dari {$prevMonth}/{$prevYear} ke {$month}/{$year}...");

        $stokCreated = 0;
        $kasCreated = 0;

        DB::transaction(function () use (
            $month,
            $year,
            $prevMonth,
            $prevYear,
            $tokoFilter,
            &$stokCreated,
            &$kasCreated
        ) {
            // 1. Carry-over StockBarangBulanan
            $prevStocks = StockBarangBulanan::query()
                ->where('tahun', $prevYear)
                ->where('bulan', $prevMonth)
                ->when(! empty($tokoFilter), fn ($q) => $q->where('toko_id', $tokoFilter))
                ->get();

            foreach ($prevStocks as $prev) {
                if ((int) $prev->qty_sisa <= 0 && (float) $prev->nilai_aset <= 0) {
                    continue;
                }

                $exists = StockBarangBulanan::where([
                    'toko_id' => $prev->toko_id,
                    'jenis_barang_id' => $prev->jenis_barang_id,
                    'tahun' => $year,
                    'bulan' => $month,
                ])->exists();

                if (! $exists) {
                    StockBarangBulanan::create([
                        'toko_id' => $prev->toko_id,
                        'jenis_barang_id' => $prev->jenis_barang_id,
                        'tahun' => $year,
                        'bulan' => $month,
                        'qty_awal' => (int) $prev->qty_sisa,
                        'qty_masuk' => 0,
                        'qty_keluar' => 0,
                        'qty_sisa' => (int) $prev->qty_sisa,
                        'nilai_aset' => (float) $prev->nilai_aset,
                        'qty_retur' => 0,
                        'nilai_retur' => 0,
                    ]);
                    $stokCreated++;
                }
            }

            // 2. Carry-over KasSaldoHistory
            $kasList = Kas::query()
                ->when(! empty($tokoFilter), fn ($q) => $q->where('toko_id', $tokoFilter))
                ->get();

            foreach ($kasList as $kas) {
                $exists = KasSaldoHistory::where([
                    'kas_id' => $kas->id,
                    'tahun' => $year,
                    'bulan' => $month,
                ])->exists();

                if ($exists) {
                    continue;
                }

                $lastHistory = KasSaldoHistory::where('kas_id', $kas->id)
                    ->where(function ($q) use ($year, $month) {
                        $q->where('tahun', '<', $year)
                            ->orWhere(function ($sub) use ($year, $month) {
                                $sub->where('tahun', $year)
                                    ->where('bulan', '<', $month);
                            });
                    })
                    ->orderByDesc('tahun')
                    ->orderByDesc('bulan')
                    ->orderByDesc('id')
                    ->first();

                if (! $lastHistory) {
                    continue;
                }

                $saldoCarry = (int) $lastHistory->saldo_akhir;

                KasSaldoHistory::create([
                    'kas_id' => $kas->id,
                    'tahun' => $year,
                    'bulan' => $month,
                    'saldo_awal' => $saldoCarry,
                    'saldo_akhir' => $saldoCarry,
                ]);
                $kasCreated++;
            }
        });

        Log::info('NERACA_CARRY_OVER_COMPLETED', [
            'target_month' => $month,
            'target_year' => $year,
            'toko_filter' => $tokoFilter,
            'stok_bulanan_created' => $stokCreated,
            'kas_history_created' => $kasCreated,
        ]);

        $this->info("Carry-over selesai: {$stokCreated} baris StockBarangBulanan, {$kasCreated} baris KasSaldoHistory dibuat.");

        return self::SUCCESS;
    }
}
