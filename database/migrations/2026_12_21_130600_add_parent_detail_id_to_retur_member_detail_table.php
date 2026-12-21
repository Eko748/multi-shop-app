<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('retur_member_detail', function (Blueprint $table) {
            $table->foreignId('parent_detail_id')
                ->nullable()
                ->after('transaksi_kasir_detail_id')
                ->constrained('retur_member_detail')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('retur_member_detail', function (Blueprint $table) {
            $table->dropForeign(['parent_detail_id']);
            $table->dropColumn('parent_detail_id');
        });
    }
};
