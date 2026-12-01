<?php

namespace App\Http\Middleware;

use App\Models\Toko;
use App\Services\NeracaBalanceValidatorService;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class ValidateNeracaBalance
{
    private const MUTATING_METHODS = ['POST', 'PUT', 'PATCH', 'DELETE'];

    private const TOKO_INPUT_KEYS = [
        'toko_id',
        'id_toko',
        'toko_asal_id',
        'toko_tujuan_id',
        'toko_pengirim_id',
        'toko_penerima_id',
        'dari_toko_id',
        'ke_toko_id',
    ];

    private const DATE_INPUT_KEYS = [
        'tanggal',
        'tgl_nota',
        'tgl_transaksi',
    ];

    public function __construct(
        protected NeracaBalanceValidatorService $validator
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (! in_array(strtoupper($request->method()), self::MUTATING_METHODS, true)) {
            return $next($request);
        }

        $tokoIds = $this->resolveTokoIds($request);
        $periods = $this->resolvePeriods($request);

        if (empty($tokoIds)) {
            return $next($request);
        }

        $beforeSnapshots = $this->captureAll($tokoIds, $periods);

        DB::beginTransaction();

        try {
            $response = $next($request);
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        if ($response->getStatusCode() >= 400) {
            DB::rollBack();

            return $response;
        }

        $actionContext = $this->buildActionContext($request);

        foreach ($tokoIds as $tokoId) {
            foreach ($periods as [$month, $year]) {
                $key = "{$tokoId}:{$year}-{$month}";
                $before = $beforeSnapshots[$key] ?? null;

                if ($before === null) {
                    continue;
                }

                $after = $this->validator->captureSnapshot($month, $year, $tokoId);
                $report = $this->validator->compareAndBuildReport(
                    $before,
                    $after,
                    $month,
                    $year,
                    $tokoId,
                    $actionContext
                );

                if ($report !== null) {
                    DB::rollBack();

                    Log::error('NERACA_UNBALANCED: Aksi dibatalkan karena Neraca tidak seimbang.', $report);

                    $shortMessage = sprintf(
                        'Aksi dibatalkan! Perubahan ini menyebabkan Neraca %s (%s) tidak seimbang antara Aktiva (%s) dan Pasiva (%s), selisih %s.',
                        $report['toko_nama'],
                        $report['periode'],
                        $report['delta']['aktiva_format'],
                        $report['delta']['pasiva_format'],
                        $report['delta']['selisih_format']
                    );

                    if ($request->expectsJson() || $request->is('api/*')) {
                        return response()->json([
                            'code' => 422,
                            'status' => 'Unprocessable Entity',
                            'neraca_unbalanced' => true,
                            'message' => $shortMessage,
                            'errors' => $report['suspected_cause'],
                            'neraca_report' => $report,
                        ], 422);
                    }

                    return redirect()->back()
                        ->withInput()
                        ->with('error', $shortMessage . ' ' . $report['suspected_cause']);
                }
            }
        }

        DB::commit();

        return $response;
    }

    private function resolveTokoIds(Request $request): array
    {
        $ids = [];

        foreach (self::TOKO_INPUT_KEYS as $key) {
            $val = $request->input($key);
            if (is_numeric($val) && (int) $val > 0) {
                $ids[] = (int) $val;
            }
        }

        $sessionTokoId = $request->hasSession() ? $request->session()->get('active_toko_id') : null;
        if (is_numeric($sessionTokoId) && (int) $sessionTokoId > 0) {
            $ids[] = (int) $sessionTokoId;
        }

        $userTokoId = $request->user()?->toko_id;
        if (is_numeric($userTokoId) && (int) $userTokoId > 0) {
            $ids[] = (int) $userTokoId;
        }

        $ids = array_values(array_unique($ids));

        if (empty($ids)) {
            return Toko::pluck('id')->map(fn ($id) => (int) $id)->all();
        }

        return $ids;
    }

    private function resolvePeriods(Request $request): array
    {
        $now = Carbon::now();
        $periods = [
            "{$now->year}-{$now->month}" => [$now->month, $now->year],
        ];

        foreach (self::DATE_INPUT_KEYS as $key) {
            $rawDate = $request->input($key);
            if (empty($rawDate) || ! is_string($rawDate)) {
                continue;
            }

            try {
                $parsed = Carbon::parse($rawDate);
                $periods["{$parsed->year}-{$parsed->month}"] = [$parsed->month, $parsed->year];
            } catch (\Throwable) {
                // Ignore unparseable date values
            }
        }

        return array_values($periods);
    }

    private function captureAll(array $tokoIds, array $periods): array
    {
        $snapshots = [];

        foreach ($tokoIds as $tokoId) {
            foreach ($periods as [$month, $year]) {
                $snapshots["{$tokoId}:{$year}-{$month}"] = $this->validator->captureSnapshot($month, $year, $tokoId);
            }
        }

        return $snapshots;
    }

    private function buildActionContext(Request $request): array
    {
        $route = $request->route();
        $user = $request->user();

        return [
            'method' => $request->method(),
            'url' => $request->path(),
            'route' => $route?->getName(),
            'controller' => $route?->getActionName(),
            'user_id' => $user?->id,
            'user_name' => $user?->nama ?? $user?->name ?? $user?->username,
        ];
    }
}
