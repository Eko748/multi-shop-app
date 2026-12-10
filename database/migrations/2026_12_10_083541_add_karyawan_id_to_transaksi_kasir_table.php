<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi_kasir', function (Blueprint $table) {
            $table->unsignedBigInteger('karyawan_id')->nullable()->after('created_by');
            $table->index('karyawan_id');
        });
    }

    public function down(): void
    {
        Schema::table('transaksi_kasir', function (Blueprint $table) {
            $table->dropIndex(['karyawan_id']);
            $table->dropColumn('karyawan_id');
        });
    }
};
