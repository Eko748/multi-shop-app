<?php

namespace App\Models;

use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    protected $guarded = [];

    protected $casts = [
        'bisa_pindah_toko' => 'boolean',
        'bisa_lihat_hpp' => 'boolean',
    ];

    public function isSuperAdmin(): bool
    {
        return (int) $this->id === 1;
    }
}
