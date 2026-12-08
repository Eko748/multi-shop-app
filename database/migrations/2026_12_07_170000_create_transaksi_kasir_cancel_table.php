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
        Schema::create('transaksi_kasir_cancel', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('transaksi_kasir_id')->index();
            $table->unsignedBigInteger('transaksi_kasir_detail_id')->index();
            $table->unsignedBigInteger('toko_id')->index();
            $table->unsignedBigInteger('barang_id')->index();
            $table->unsignedBigInteger('member_id')->nullable()->index();
            $table->unsignedBigInteger('deleted_by')->nullable()->index();
            $table->string('nota')->index();
            $table->integer('qty');
            $table->dateTime('tanggal_transaksi')->index();
            $table->dateTime('tanggal_hapus')->index();
            $table->string('status_cancel', 50)->index();
            $table->enum('tipe_hapus', ['nota', 'detail'])->default('detail');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index(['toko_id', 'tanggal_hapus']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_kasir_cancel');
    }
};
