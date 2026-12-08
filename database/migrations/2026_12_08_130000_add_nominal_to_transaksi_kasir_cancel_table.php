<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transaksi_kasir_cancel', function (Blueprint $table) {
            $table->decimal('nominal', 15, 6)->default(0)->after('qty');
        });

        DB::table('transaksi_kasir_cancel as c')
            ->join('transaksi_kasir_detail as d', 'c.transaksi_kasir_detail_id', '=', 'd.id')
            ->update(['c.nominal' => DB::raw('d.subtotal')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaksi_kasir_cancel', function (Blueprint $table) {
            $table->dropColumn('nominal');
        });
    }
};
