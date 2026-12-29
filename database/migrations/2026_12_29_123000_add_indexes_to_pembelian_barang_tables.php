<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembelian_barang', function (Blueprint $table) {
            $table->index(['toko_id', 'tanggal', 'status'], 'pb_toko_tanggal_status_idx');
            $table->index('tanggal', 'pb_tanggal_idx');
            $table->index('nota', 'pb_nota_idx');
            $table->index('supplier_id', 'pb_supplier_id_idx');
            $table->index('deleted_at', 'pb_deleted_at_idx');
        });

        Schema::table('pembelian_barang_detail', function (Blueprint $table) {
            $table->index('pembelian_barang_id', 'pbd_pembelian_barang_id_idx');
            $table->index('barang_id', 'pbd_barang_id_idx');
            $table->index('stock_barang_batch_id', 'pbd_stock_barang_batch_id_idx');
        });

        Schema::table('pembelian_barang_detail_temp', function (Blueprint $table) {
            $table->index('pembelian_barang_id', 'pbdt_pembelian_barang_id_idx');
            $table->index('barang_id', 'pbdt_barang_id_idx');
        });
    }

    public function down(): void
    {
        Schema::table('pembelian_barang', function (Blueprint $table) {
            $table->dropIndex('pb_toko_tanggal_status_idx');
            $table->dropIndex('pb_tanggal_idx');
            $table->dropIndex('pb_nota_idx');
            $table->dropIndex('pb_supplier_id_idx');
            $table->dropIndex('pb_deleted_at_idx');
        });

        Schema::table('pembelian_barang_detail', function (Blueprint $table) {
            $table->dropIndex('pbd_pembelian_barang_id_idx');
            $table->dropIndex('pbd_barang_id_idx');
            $table->dropIndex('pbd_stock_barang_batch_id_idx');
        });

        Schema::table('pembelian_barang_detail_temp', function (Blueprint $table) {
            $table->dropIndex('pbdt_pembelian_barang_id_idx');
            $table->dropIndex('pbdt_barang_id_idx');
        });
    }
};
