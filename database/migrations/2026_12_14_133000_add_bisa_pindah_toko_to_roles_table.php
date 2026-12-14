<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            if (! Schema::hasColumn('roles', 'bisa_pindah_toko')) {
                $table->boolean('bisa_pindah_toko')->default(false)->after('informasi');
            }
        });

        // Super Admin (id = 1) selalu memiliki akses pindah toko
        DB::table('roles')->where('id', 1)->update(['bisa_pindah_toko' => true]);
    }

    public function down(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            if (Schema::hasColumn('roles', 'bisa_pindah_toko')) {
                $table->dropColumn('bisa_pindah_toko');
            }
        });
    }
};
