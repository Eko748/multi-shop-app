<?php

namespace Tests\Unit;

use App\Services\NeracaBalanceValidatorService;
use App\Services\NeracaKeuanganService;
use Mockery;
use Tests\TestCase;

class NeracaBalanceValidatorServiceTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    private function makeNeracaPayload(int $kasBesar, int $stok, int $modal, int $laba): array
    {
        $totalAktiva = $kasBesar + $stok;
        $totalPasiva = $modal + $laba;

        return [
            'data' => [
                [
                    'kategori' => 'AKTIVA',
                    'total' => $totalAktiva,
                    'subkategori' => [
                        [
                            'judul' => 'I. ASET LANCAR',
                            'total' => $totalAktiva,
                            'item' => [
                                ['kode' => 'I.1', 'nama' => 'Kas Besar', 'nilai' => $kasBesar],
                                ['kode' => 'I.1.1', 'nama' => 'Kas Besar - Handphone', 'nilai' => $kasBesar, 'sub' => 'I.1'],
                                ['kode' => 'I.4', 'nama' => 'Stok Barang Jualan (10)', 'nilai' => $stok],
                                ['kode' => 'I.4.1', 'nama' => 'Handphone (10)', 'nilai' => $stok, 'sub' => 'I.4'],
                            ],
                        ],
                    ],
                ],
                [
                    'kategori' => 'PASIVA',
                    'total' => $totalPasiva,
                    'subkategori' => [
                        [
                            'judul' => 'IV. EKUITAS',
                            'total' => $totalPasiva,
                            'item' => [
                                ['kode' => 'IV.1', 'nama' => 'Modal', 'nilai' => $modal],
                                ['kode' => 'IV.3', 'nama' => 'Laba (Rugi) Berjalan', 'nilai' => $laba],
                            ],
                        ],
                    ],
                ],
            ],
            'note' => [],
        ];
    }

    public function test_balanced_action_returns_null_report(): void
    {
        $neracaMock = Mockery::mock(NeracaKeuanganService::class);
        $neracaMock->shouldReceive('generateNeraca')
            ->twice()
            ->andReturn(
                $this->makeNeracaPayload(1_000_000, 500_000, 1_500_000, 0),
                $this->makeNeracaPayload(1_200_000, 350_000, 1_500_000, 50_000)
            );

        $validator = new NeracaBalanceValidatorService($neracaMock);
        $before = $validator->captureSnapshot(11, 2026, 1);
        $after = $validator->captureSnapshot(11, 2026, 1);

        $this->assertFalse($validator->isUnbalanced($before, $after));
        $this->assertNull($validator->compareAndBuildReport($before, $after, 11, 2026, 1));
    }

    public function test_unbalanced_action_builds_detailed_report(): void
    {
        $neracaMock = Mockery::mock(NeracaKeuanganService::class);
        $neracaMock->shouldReceive('generateNeraca')
            ->twice()
            ->andReturn(
                $this->makeNeracaPayload(1_000_000, 500_000, 1_500_000, 0),
                $this->makeNeracaPayload(1_200_000, 500_000, 1_500_000, 50_000)
            );

        $validator = new NeracaBalanceValidatorService($neracaMock);
        $before = $validator->captureSnapshot(11, 2026, 1);
        $after = $validator->captureSnapshot(11, 2026, 1);

        $this->assertTrue($validator->isUnbalanced($before, $after));

        $report = $validator->compareAndBuildReport($before, $after, 11, 2026, 1, [
            'method' => 'POST',
            'url' => 'api/transaksi-barang/kasir/post',
        ]);

        $this->assertNotNull($report);
        $this->assertSame(200_000, $report['delta']['aktiva']);
        $this->assertSame(50_000, $report['delta']['pasiva']);
        $this->assertSame(150_000, $report['delta']['selisih']);
        $this->assertNotEmpty($report['changed_items']);
        $this->assertStringContainsString('Kas Besar - Handphone', $report['suspected_cause']);
        $this->assertStringContainsString('Laba (Rugi) Berjalan', $report['suspected_cause']);
        $this->assertStringContainsString('LAPORAN VALIDASI NERACA TIDAK SEIMBANG', $report['summary_text']);
    }
}
