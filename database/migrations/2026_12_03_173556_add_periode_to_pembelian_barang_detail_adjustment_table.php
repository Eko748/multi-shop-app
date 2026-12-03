<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembelian_barang_detail_adjustment', function (Blueprint $table) {
            $table->string('periode_asal', 7)->nullable()->after('nominal_stok');
            $table->string('periode_koreksi', 7)->nullable()->after('periode_asal');
            $table->text('alasan')->nullable()->after('periode_koreksi');
        });
    }

    public function down(): void
    {
        Schema::table('pembelian_barang_detail_adjustment', function (Blueprint $table) {
            $table->dropColumn(['periode_asal', 'periode_koreksi', 'alasan']);
        });
    }
};
