<?php

namespace App\Console\Commands;

use App\Helpers\RupiahGenerate;
use App\Models\Toko;
use App\Services\NeracaKeuanganService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class NeracaAuditCommand extends Command
{
    protected $signature = 'neraca:audit
        {--month= : Bulan (1-12), default bulan ini}
        {--year= : Tahun, default tahun ini}
        {--toko= : ID toko tertentu (opsional)}';

    protected $description = 'Audit keseimbangan Neraca (Aktiva vs Pasiva) untuk seluruh atau toko tertentu';

    public function __construct(
        protected NeracaKeuanganService $neracaService
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $now = Carbon::now();
        $month = (int) ($this->option('month') ?: $now->month);
        $year = (int) ($this->option('year') ?: $now->year);
        $tokoFilter = $this->option('toko');

        $tokos = Toko::query()
            ->when(! empty($tokoFilter), fn ($q) => $q->where('id', $tokoFilter))
            ->orderBy('id')
            ->get();

        if ($tokos->isEmpty()) {
            $this->warn('Tidak ada toko ditemukan.');

            return self::SUCCESS;
        }

        $rows = [];
        $unbalancedList = [];

        foreach ($tokos as $toko) {
            try {
                $result = $this->neracaService->generateNeraca($month, $year, $toko->id);
                $data = $result['data'] ?? [];
                $aktiva = (int) ($data[0]['total'] ?? 0);
                $pasiva = (int) ($data[1]['total'] ?? 0);
                $selisih = $aktiva - $pasiva;
                $isBalanced = $selisih === 0;

                $rows[] = [
                    $toko->id,
                    $toko->nama ?? '-',
                    "{$month}/{$year}",
                    RupiahGenerate::build($aktiva),
                    RupiahGenerate::build($pasiva),
                    ($selisih > 0 ? '+' : ($selisih < 0 ? '-' : '')) . RupiahGenerate::build(abs($selisih)),
                    $isBalanced ? 'SEIMBANG' : 'MISS',
                ];

                if (! $isBalanced) {
                    $unbalancedList[] = [
                        'toko_id' => $toko->id,
                        'toko_nama' => $toko->nama,
                        'month' => $month,
                        'year' => $year,
                        'aktiva' => $aktiva,
                        'pasiva' => $pasiva,
                        'selisih' => $selisih,
                    ];
                }
            } catch (\Throwable $e) {
                $rows[] = [
                    $toko->id,
                    $toko->nama ?? '-',
                    "{$month}/{$year}",
                    'ERROR',
                    'ERROR',
                    'ERROR',
                    'ERROR: ' . $e->getMessage(),
                ];

                $unbalancedList[] = [
                    'toko_id' => $toko->id,
                    'toko_nama' => $toko->nama,
                    'month' => $month,
                    'year' => $year,
                    'error' => $e->getMessage(),
                ];
            }
        }

        $this->table(
            ['ID', 'Toko', 'Periode', 'Aktiva', 'Pasiva', 'Selisih', 'Status'],
            $rows
        );

        if (! empty($unbalancedList)) {
            Log::warning('NERACA_DAILY_AUDIT_UNBALANCED', [
                'checked_at' => now()->toDateTimeString(),
                'month' => $month,
                'year' => $year,
                'unbalanced_count' => count($unbalancedList),
                'details' => $unbalancedList,
            ]);

            $this->error(count($unbalancedList) . ' toko memiliki Neraca tidak seimbang. Detail dicatat ke log.');

            return self::FAILURE;
        }

        $this->info("Seluruh toko ({$tokos->count()}) seimbang pada periode {$month}/{$year}.");

        return self::SUCCESS;
    }
}
