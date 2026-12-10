<?php

namespace Database\Seeders;

use App\Models\Karyawan;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class KaryawanSeeder extends Seeder
{
    public function run(): void
    {
        $kasirRoleIds = Role::whereRaw('LOWER(name) = ?', ['kasir'])->pluck('id');

        if ($kasirRoleIds->isNotEmpty()) {
            $users = User::where(function ($q) use ($kasirRoleIds) {
                $q->whereIn('role_id', $kasirRoleIds)
                    ->orWhereHas('roles', function ($rq) use ($kasirRoleIds) {
                        $rq->whereIn('id', $kasirRoleIds);
                    });
            })->get();
        } else {
            $users = User::all();
        }

        $count = 0;

        foreach ($users as $user) {
            $tokoId = $user->getRawOriginal('toko_id') ?? $user->toko_id;

            if (empty($tokoId) || ! is_numeric($tokoId)) {
                continue;
            }

            $karyawan = Karyawan::firstOrCreate(
                [
                    'toko_id' => (int) $tokoId,
                    'nama' => $user->nama,
                ],
                [
                    'alamat' => $user->alamat ?? null,
                    'created_by' => $user->id,
                ]
            );

            if ($karyawan->wasRecentlyCreated) {
                $count++;
            }
        }

        $this->command?->info("KaryawanSeeder berhasil dijalankan. {$count} karyawan ditambahkan.");
    }
}
