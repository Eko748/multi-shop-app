<?php

namespace Tests\Unit;

use App\Models\TransaksiKasirCancel;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class TransaksiKasirCancelTest extends TestCase
{
    public function test_hitung_status_cancel_bulan_ini(): void
    {
        $trx = Carbon::parse('2026-12-01 10:00:00');
        $hapus = Carbon::parse('2026-12-07 16:00:00');

        $this->assertSame('Bulan Ini', TransaksiKasirCancel::hitungStatusCancel($trx, $hapus));
    }

    public function test_hitung_status_cancel_bulan_lalu(): void
    {
        $trx = Carbon::parse('2026-11-30 23:59:59');
        $hapus = Carbon::parse('2026-12-01 00:00:01');

        $this->assertSame('Bulan Lalu', TransaksiKasirCancel::hitungStatusCancel($trx, $hapus));
    }

    public function test_hitung_status_cancel_beberapa_bulan_lalu_termasuk_lintas_tahun(): void
    {
        $trx = Carbon::parse('2026-09-15 09:00:00');
        $hapus = Carbon::parse('2026-12-07 16:00:00');

        $this->assertSame('3 Bulan Lalu', TransaksiKasirCancel::hitungStatusCancel($trx, $hapus));

        $trxLintasTahun = Carbon::parse('2025-10-10 09:00:00');
        $this->assertSame('14 Bulan Lalu', TransaksiKasirCancel::hitungStatusCancel($trxLintasTahun, $hapus));
    }
}
