<?php

namespace App\Services;

use App\Helpers\RupiahGenerate;
use App\Models\Toko;
use Carbon\Carbon;

class NeracaBalanceValidatorService
{
    private const PARENT_CODES = ['I.1', 'I.2', 'I.3', 'I.4', 'I.6'];

    private const FIXED_CODES = [
        'I.1', 'I.2', 'I.3', 'I.4', 'I.5', 'I.6', 'I.6.1', 'I.6.2', 'I.7', 'I.8',
        'II.1', 'II.2', 'IV.1', 'IV.2',
    ];

    public function __construct(
        protected NeracaKeuanganService $neracaService
    ) {}

    public function captureSnapshot(int $month, int $year, int $tokoId): array
    {
        $result = $this->neracaService->generateNeraca($month, $year, $tokoId);
        $data = $result['data'] ?? [];

        $aktiva = (int) ($data[0]['total'] ?? 0);
        $pasiva = (int) ($data[1]['total'] ?? 0);

        return [
            'aktiva' => $aktiva,
            'pasiva' => $pasiva,
            'selisih' => $aktiva - $pasiva,
            'items' => $this->flattenItems($data),
        ];
    }

    public function isUnbalanced(array $before, array $after): bool
    {
        $deltaSelisih = ($after['selisih'] ?? 0) - ($before['selisih'] ?? 0);

        return $deltaSelisih !== 0;
    }

    public function compareAndBuildReport(
        array $before,
        array $after,
        int $month,
        int $year,
        int $tokoId,
        array $actionContext = []
    ): ?array {
        if (! $this->isUnbalanced($before, $after)) {
            return null;
        }

        $deltaAktiva = $after['aktiva'] - $before['aktiva'];
        $deltaPasiva = $after['pasiva'] - $before['pasiva'];
        $deltaSelisih = $after['selisih'] - $before['selisih'];

        $changedItems = $this->diffItems($before['items'] ?? [], $after['items'] ?? []);

        $toko = Toko::find($tokoId);
        $tokoNama = $toko->nama ?? ("Toko #{$tokoId}");
        Carbon::setLocale('id');
        $periode = Carbon::create($year, $month, 1)->translatedFormat('F Y');

        $suspectedCause = $this->buildSuspectedCause(
            $deltaAktiva,
            $deltaPasiva,
            $deltaSelisih,
            $changedItems,
            $before['selisih'],
            $after['selisih']
        );

        $report = [
            'toko_id' => $tokoId,
            'toko_nama' => $tokoNama,
            'month' => $month,
            'year' => $year,
            'periode' => $periode,
            'before' => [
                'aktiva' => $before['aktiva'],
                'pasiva' => $before['pasiva'],
                'selisih' => $before['selisih'],
                'aktiva_format' => RupiahGenerate::build($before['aktiva']),
                'pasiva_format' => RupiahGenerate::build($before['pasiva']),
                'selisih_format' => $this->formatSignedRupiah($before['selisih']),
            ],
            'after' => [
                'aktiva' => $after['aktiva'],
                'pasiva' => $after['pasiva'],
                'selisih' => $after['selisih'],
                'aktiva_format' => RupiahGenerate::build($after['aktiva']),
                'pasiva_format' => RupiahGenerate::build($after['pasiva']),
                'selisih_format' => $this->formatSignedRupiah($after['selisih']),
            ],
            'delta' => [
                'aktiva' => $deltaAktiva,
                'pasiva' => $deltaPasiva,
                'selisih' => $deltaSelisih,
                'aktiva_format' => $this->formatSignedRupiah($deltaAktiva),
                'pasiva_format' => $this->formatSignedRupiah($deltaPasiva),
                'selisih_format' => $this->formatSignedRupiah($deltaSelisih),
            ],
            'changed_items' => $changedItems,
            'suspected_cause' => $suspectedCause,
            'action' => array_merge([
                'timestamp' => now()->toDateTimeString(),
            ], $actionContext),
        ];

        $report['summary_text'] = $this->buildSummaryText($report);

        return $report;
    }

    private function flattenItems(array $neracaData): array
    {
        $flattened = [];

        foreach ($neracaData as $category) {
            $kategori = $category['kategori'] ?? '';
            foreach ($category['subkategori'] ?? [] as $subcat) {
                $subjudul = $subcat['judul'] ?? '';
                foreach ($subcat['item'] ?? [] as $item) {
                    $kode = (string) ($item['kode'] ?? '');
                    $nama = (string) ($item['nama'] ?? '');
                    $nilai = (int) ($item['nilai'] ?? 0);
                    $key = $this->makeItemKey($kode, $nama, $subjudul);

                    $flattened[$key] = [
                        'key' => $key,
                        'kategori' => $kategori,
                        'subkategori' => $subjudul,
                        'kode' => $kode,
                        'nama' => $nama,
                        'nilai' => $nilai,
                        'is_parent' => in_array($kode, self::PARENT_CODES, true),
                    ];
                }
            }
        }

        return $flattened;
    }

    private function makeItemKey(string $kode, string $nama, string $subjudul): string
    {
        if (in_array($kode, self::FIXED_CODES, true) || str_starts_with($kode, 'IV.')) {
            return $kode;
        }

        if (str_starts_with($kode, 'I.4.')) {
            $baseNama = preg_replace('/\s*\([\d\.]+\)$/', '', $nama);

            return 'I.4|' . $baseNama;
        }

        return $subjudul . '|' . $nama;
    }

    private function diffItems(array $beforeItems, array $afterItems): array
    {
        $allKeys = array_unique(array_merge(array_keys($beforeItems), array_keys($afterItems)));
        $changes = [];

        foreach ($allKeys as $key) {
            $b = $beforeItems[$key] ?? null;
            $a = $afterItems[$key] ?? null;

            $beforeVal = (int) ($b['nilai'] ?? 0);
            $afterVal = (int) ($a['nilai'] ?? 0);
            $delta = $afterVal - $beforeVal;

            if ($delta === 0) {
                continue;
            }

            $meta = $a ?? $b;
            $changes[] = [
                'kategori' => $meta['kategori'],
                'subkategori' => $meta['subkategori'],
                'kode' => $meta['kode'],
                'nama' => $meta['nama'],
                'is_parent' => $meta['is_parent'],
                'before' => $beforeVal,
                'after' => $afterVal,
                'delta' => $delta,
                'before_format' => RupiahGenerate::build($beforeVal),
                'after_format' => RupiahGenerate::build($afterVal),
                'delta_format' => $this->formatSignedRupiah($delta),
            ];
        }

        return $changes;
    }

    private function buildSuspectedCause(
        int $deltaAktiva,
        int $deltaPasiva,
        int $deltaSelisih,
        array $changedItems,
        int $beforeSelisih,
        int $afterSelisih
    ): string {
        $leafChanges = array_values(array_filter($changedItems, fn ($item) => ! ($item['is_parent'] ?? false)));
        $aktivaChanges = array_values(array_filter($leafChanges, fn ($item) => ($item['kategori'] ?? '') === 'AKTIVA'));
        $pasivaChanges = array_values(array_filter($leafChanges, fn ($item) => ($item['kategori'] ?? '') === 'PASIVA'));

        $aktivaList = $this->formatChangeList($aktivaChanges);
        $pasivaList = $this->formatChangeList($pasivaChanges);

        $parts = [];
        $parts[] = sprintf(
            'Aksi ini mengubah Aktiva sebesar %s dan Pasiva sebesar %s, sehingga menimbulkan selisih baru sebesar %s.',
            $this->formatSignedRupiah($deltaAktiva),
            $this->formatSignedRupiah($deltaPasiva),
            $this->formatSignedRupiah($deltaSelisih)
        );

        if ($beforeSelisih !== 0) {
            $parts[] = sprintf(
                'Catatan: Sebelum aksi ini, Neraca sudah memiliki selisih historis %s (menjadi %s setelah aksi).',
                $this->formatSignedRupiah($beforeSelisih),
                $this->formatSignedRupiah($afterSelisih)
            );
        }

        $parts[] = 'Komponen Aktiva yang berubah: ' . ($aktivaList ?: 'Tidak ada perubahan') . '.';
        $parts[] = 'Komponen Pasiva yang berubah: ' . ($pasivaList ?: 'Tidak ada perubahan') . '.';

        return implode(' ', $parts);
    }

    private function formatChangeList(array $items): string
    {
        if (empty($items)) {
            return '';
        }

        $labels = array_map(function ($item) {
            return sprintf('[%s] %s (%s)', $item['kode'], $item['nama'], $item['delta_format']);
        }, $items);

        return implode(', ', $labels);
    }

    private function formatSignedRupiah(int $amount): string
    {
        if ($amount > 0) {
            return '+' . RupiahGenerate::build($amount);
        }
        if ($amount < 0) {
            return '-' . RupiahGenerate::build(abs($amount));
        }

        return RupiahGenerate::build(0);
    }

    private function buildSummaryText(array $report): string
    {
        $action = $report['action'];
        $lines = [
            '=== LAPORAN VALIDASI NERACA TIDAK SEIMBANG ===',
            "Waktu       : {$action['timestamp']}",
            "Toko        : {$report['toko_nama']} (ID: {$report['toko_id']})",
            "Periode     : {$report['periode']} ({$report['month']}/{$report['year']})",
            'Aksi        : ' . ($action['method'] ?? '-') . ' ' . ($action['url'] ?? '-'),
            'Controller  : ' . ($action['controller'] ?? '-'),
            'User        : ' . ($action['user_name'] ?? '-') . ' (ID: ' . ($action['user_id'] ?? '-') . ')',
            '',
            '--- Ringkasan Aktiva vs Pasiva ---',
            "Aktiva      : {$report['before']['aktiva_format']} -> {$report['after']['aktiva_format']} ({$report['delta']['aktiva_format']})",
            "Pasiva      : {$report['before']['pasiva_format']} -> {$report['after']['pasiva_format']} ({$report['delta']['pasiva_format']})",
            "Selisih Aksi: {$report['delta']['selisih_format']}",
            "Selisih Total: {$report['after']['selisih_format']}",
            '',
            '--- Analisa Penyebab ---',
            $report['suspected_cause'],
            '',
            '--- Rincian Komponen Berubah ---',
        ];

        foreach ($report['changed_items'] as $item) {
            $prefix = $item['is_parent'] ? '' : '  ';
            $lines[] = sprintf(
                '%s[%s] %s %s: %s -> %s (%s)',
                $prefix,
                $item['kategori'],
                $item['kode'],
                $item['nama'],
                $item['before_format'],
                $item['after_format'],
                $item['delta_format']
            );
        }

        return implode("\n", $lines);
    }
}
