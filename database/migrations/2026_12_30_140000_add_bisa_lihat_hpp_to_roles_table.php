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
            if (! Schema::hasColumn('roles', 'bisa_lihat_hpp')) {
                $table->boolean('bisa_lihat_hpp')->default(false)->after('bisa_pindah_toko');
            }
        });

        // Super Admin (id = 1) selalu memiliki akses melihat HPP
        DB::table('roles')->where('id', 1)->update(['bisa_lihat_hpp' => true]);
    }

    public function down(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            if (Schema::hasColumn('roles', 'bisa_lihat_hpp')) {
                $table->dropColumn('bisa_lihat_hpp');
            }
        });
    }
};
