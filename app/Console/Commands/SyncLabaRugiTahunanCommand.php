<?php

namespace App\Console\Commands;

use App\Helpers\RupiahGenerate;
use App\Models\Kas;
use App\Models\KasMutasi;
use App\Models\LabaRugi;
use App\Models\LabaRugiTahunan;
use App\Models\Toko;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SyncLabaRugiTahunanCommand extends Command
{
    protected $signature = 'neraca:sync-laba-tahunan
        {--year= : Tahun yang akan disinkronkan (default: tahun lalu)}
        {--toko= : ID toko tertentu (opsional)}
        {--dry-run : Hanya tampilkan perbandingan tanpa mengubah database}
        {--without-mutasi : Abaikan netto mutasi KasMutasi antar toko untuk toko Parent}';

    protected $description = 'Sinkronkan tabel laba_rugi_tahunan dari akumulasi laba_rugi bulanan (Jan-Des) agar Neraca pergantian tahun tetap seimbang';

    public function handle(): int
    {
        $year = (int) ($this->option('year') ?: Carbon::now()->subYear()->year);
        $tokoFilter = $this->option('toko');
        $isDryRun = (bool) $this->option('dry-run');
        $includeMutasi = ! $this->option('without-mutasi');

        $tokos = Toko::query()
            ->when(! empty($tokoFilter), fn ($q) => $q->where('id', $tokoFilter))
            ->orderBy('id')
            ->get();

        if ($tokos->isEmpty()) {
            $this->warn('Tidak ada toko ditemukan.');

            return self::SUCCESS;
        }

        $modeLabel = $isDryRun ? '[DRY-RUN] ' : '';
        $this->info("{$modeLabel}Menyinkronkan laba_rugi_tahunan tahun {$year}...");

        $rows = [];
        $updatedDetails = [];

        DB::transaction(function () use (
            $tokos,
            $year,
            $isDryRun,
            $includeMutasi,
            &$rows,
            &$updatedDetails
        ) {
            foreach ($tokos as $toko) {
                $isParent = empty($toko->parent_id);

                $summary = LabaRugi::query()
                    ->where('toko_id', $toko->id)
                    ->where('tahun', $year)
                    ->whereBetween('bulan', [1, 12])
                    ->selectRaw('
                        COALESCE(SUM(pendapatan), 0) as total_pendapatan,
                        COALESCE(SUM(beban), 0) as total_beban,
                        COALESCE(SUM(laba_bersih), 0) as total_laba_bersih
                    ')
                    ->first();

                $sumPendapatan = (float) ($summary->total_pendapatan ?? 0);
                $sumBeban = (float) ($summary->total_beban ?? 0);
                $sumBulanan = (int) round((float) ($summary->total_laba_bersih ?? 0));

                $nettoMutasi = 0;
                if ($isParent && $includeMutasi) {
                    $nettoMutasi = $this->calculateNettoMutasiParent($toko->id, $year);
                }

                $targetPendapatan = $sumPendapatan + ($nettoMutasi > 0 ? $nettoMutasi : 0);
                $targetBeban = $sumBeban + ($nettoMutasi < 0 ? abs($nettoMutasi) : 0);
                $targetLabaBersih = $sumBulanan + $nettoMutasi;

                $existing = LabaRugiTahunan::where('toko_id', $toko->id)
                    ->where('tahun', $year)
                    ->first();

                $oldLabaBersih = $existing ? (int) round((float) $existing->laba_bersih) : 0;
                $selisih = $targetLabaBersih - $oldLabaBersih;

                $isChanged = ! $existing
                    || $oldLabaBersih !== $targetLabaBersih
                    || (float) $existing->pendapatan !== (float) $targetPendapatan
                    || (float) $existing->beban !== (float) $targetBeban;

                $status = $isChanged
                    ? ($isDryRun ? 'AKAN UPDATE' : 'UPDATED')
                    : 'SINKRON';

                if ($isChanged && ! $isDryRun) {
                    LabaRugiTahunan::updateOrCreate(
                        [
                            'toko_id' => $toko->id,
                            'tahun' => $year,
                        ],
                        [
                            'pendapatan' => $targetPendapatan,
                            'beban' => $targetBeban,
                            'laba_bersih' => $targetLabaBersih,
                        ]
                    );

                    $updatedDetails[] = [
                        'toko_id' => $toko->id,
                        'toko_nama' => $toko->nama,
                        'tahun' => $year,
                        'old_laba_bersih' => $oldLabaBersih,
                        'new_laba_bersih' => $targetLabaBersih,
                        'netto_mutasi' => $nettoMutasi,
                        'selisih' => $selisih,
                    ];
                }

                $rows[] = [
                    $toko->id,
                    $toko->nama ?? '-',
                    $isParent ? 'Parent' : 'Child',
                    $this->formatSigned($sumBulanan),
                    $this->formatSigned($nettoMutasi),
                    $this->formatSigned($targetLabaBersih),
                    $this->formatSigned($oldLabaBersih),
                    $this->formatSigned($selisih),
                    $status,
                ];
            }
        });

        $this->table(
            ['ID', 'Toko', 'Tipe', 'Sum Bulanan', 'Netto Mutasi', 'Target LRT', 'LRT Lama', 'Selisih', 'Status'],
            $rows
        );

        if (! $isDryRun && ! empty($updatedDetails)) {
            Log::info('NERACA_SYNC_LABA_TAHUNAN_COMPLETED', [
                'year' => $year,
                'toko_filter' => $tokoFilter,
                'include_mutasi' => $includeMutasi,
                'updated_count' => count($updatedDetails),
                'details' => $updatedDetails,
            ]);
        }

        if ($isDryRun) {
            $this->comment('Mode --dry-run aktif. Tidak ada perubahan yang disimpan ke database.');
        } else {
            $count = count($updatedDetails);
            $this->info("Selesai: {$count} toko diperbarui pada laba_rugi_tahunan tahun {$year}.");
        }

        return self::SUCCESS;
    }

    /**
     * Hitung netto mutasi KasMutasi antar toko (Parent <-> Child) sepanjang tahun target,
     * mengikuti logika yang sama dengan LabaRugiService::hitungLabaRugiRange().
     */
    private function calculateNettoMutasiParent(int $tokoId, int $year): int
    {
        $parentKasIds = Kas::where('toko_id', $tokoId)->pluck('id')->toArray();

        if (empty($parentKasIds)) {
            return 0;
        }

        $mutasiList = KasMutasi::with(['kasAsal', 'kasTujuan'])
            ->whereYear('tanggal', $year)
            ->where(function ($q) use ($parentKasIds) {
                $q->whereIn('kas_asal_id', $parentKasIds)
                    ->orWhereIn('kas_tujuan_id', $parentKasIds);
            })
            ->get();

        $nettoMutasi = 0;

        foreach ($mutasiList as $m) {
            $tokoAsalId = $m->kasAsal?->toko_id;
            $tokoTujuanId = $m->kasTujuan?->toko_id;

            if ($tokoAsalId != $tokoTujuanId) {
                $isMasuk = in_array($m->kas_tujuan_id, $parentKasIds);
                $isKeluar = in_array($m->kas_asal_id, $parentKasIds);

                if ($isMasuk) {
                    $nettoMutasi += $m->nominal;
                } elseif ($isKeluar) {
                    $nettoMutasi -= $m->nominal;
                }
            }
        }

        return (int) $nettoMutasi;
    }

    private function formatSigned(int $amount): string
    {
        if ($amount > 0) {
            return '+' . RupiahGenerate::build($amount);
        }
        if ($amount < 0) {
            return '-' . RupiahGenerate::build(abs($amount));
        }

        return RupiahGenerate::build(0);
    }
}
