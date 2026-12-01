<?php

namespace Tests\Feature;

use App\Http\Middleware\ValidateNeracaBalance;
use App\Services\NeracaBalanceValidatorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Mockery;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class ValidateNeracaBalanceMiddlewareTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_get_request_skips_validation(): void
    {
        $validator = Mockery::mock(NeracaBalanceValidatorService::class);
        $validator->shouldNotReceive('captureSnapshot');

        $middleware = new ValidateNeracaBalance($validator);
        $request = Request::create('/api/transaksi-barang/kasir/get', 'GET');

        $response = $middleware->handle($request, fn () => response()->json(['ok' => true], 200));

        $this->assertSame(200, $response->getStatusCode());
    }

    public function test_unbalanced_post_rolls_back_and_returns_422(): void
    {
        DB::shouldReceive('beginTransaction')->once();
        DB::shouldReceive('rollBack')->once();
        DB::shouldNotReceive('commit');
        Log::shouldReceive('error')->once();

        $validator = Mockery::mock(NeracaBalanceValidatorService::class);
        $validator->shouldReceive('captureSnapshot')
            ->twice()
            ->andReturn(
                ['aktiva' => 1000, 'pasiva' => 1000, 'selisih' => 0, 'items' => []],
                ['aktiva' => 1200, 'pasiva' => 1000, 'selisih' => 200, 'items' => []]
            );
        $validator->shouldReceive('compareAndBuildReport')
            ->once()
            ->andReturn([
                'toko_id' => 1,
                'toko_nama' => 'Toko Test',
                'month' => 12,
                'year' => 2026,
                'periode' => 'Desember 2026',
                'delta' => [
                    'aktiva_format' => '+Rp 200',
                    'pasiva_format' => 'Rp 0',
                    'selisih_format' => '+Rp 200',
                ],
                'suspected_cause' => 'Aktiva berubah +Rp 200 tanpa perubahan Pasiva.',
                'summary_text' => 'Laporan lengkap',
            ]);

        $middleware = new ValidateNeracaBalance($validator);
        $request = Request::create('/api/transaksi-barang/kasir/post', 'POST', [
            'toko_id' => 1,
            'tanggal' => '2026-12-01',
        ]);
        $request->headers->set('Accept', 'application/json');

        $response = $middleware->handle($request, fn () => new Response('{"ok":true}', 201));

        $this->assertSame(422, $response->getStatusCode());
        $payload = json_decode($response->getContent(), true);
        $this->assertTrue($payload['neraca_unbalanced']);
        $this->assertArrayHasKey('neraca_report', $payload);
    }

    public function test_balanced_post_commits_and_returns_original_response(): void
    {
        DB::shouldReceive('beginTransaction')->once();
        DB::shouldReceive('commit')->once();
        DB::shouldNotReceive('rollBack');

        $validator = Mockery::mock(NeracaBalanceValidatorService::class);
        $validator->shouldReceive('captureSnapshot')
            ->twice()
            ->andReturn(
                ['aktiva' => 1000, 'pasiva' => 1000, 'selisih' => 0, 'items' => []],
                ['aktiva' => 1200, 'pasiva' => 1200, 'selisih' => 0, 'items' => []]
            );
        $validator->shouldReceive('compareAndBuildReport')
            ->once()
            ->andReturn(null);

        $middleware = new ValidateNeracaBalance($validator);
        $request = Request::create('/api/transaksi-barang/kasir/post', 'POST', [
            'toko_id' => 1,
            'tanggal' => '2026-12-01',
        ]);

        $response = $middleware->handle($request, fn () => response()->json(['ok' => true], 201));

        $this->assertSame(201, $response->getStatusCode());
    }
}
