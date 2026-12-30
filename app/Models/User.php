<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, HasRoles;

    protected $guarded = [];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function canSwitchToko(): bool
    {
        if ((int) $this->role_id === 1) {
            return true;
        }

        $role = $this->relationLoaded('leveluser') ? $this->leveluser : $this->leveluser()->first();

        return (bool) ($role->bisa_pindah_toko ?? false);
    }

    public function canViewHpp(): bool
    {
        if ((int) $this->role_id === 1) {
            return true;
        }

        $role = $this->relationLoaded('leveluser') ? $this->leveluser : $this->leveluser()->first();

        return (bool) ($role->bisa_lihat_hpp ?? false);
    }

    public function getTokoIdAttribute($value)
    {
        if ($this->canSwitchToko() && session()->has('active_toko_id')) {
            return session('active_toko_id');
        }

        return $value;
    }

    public function catatanBelumDibaca()
    {
        return $this->hasMany(Catatan::class, 'toko_tujuan_id', 'toko_id')
            ->where('is_read', 0);
    }

    public function leveluser(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function toko(): BelongsTo
    {
        return $this->belongsTo(Toko::class, 'toko_id');
    }

    public function user(): HasMany
    {
        return $this->hasMany(User::class, 'id_user', 'id');
    }

    public function role()
    {
        return $this->belongsTo(\Spatie\Permission\Models\Role::class, 'role_id');
    }

    public function getAllPermissionsAttribute()
    {
        if ((int) $this->role_id === 1) {
            return Permission::all();
        }

        return $this->role ? $this->role->permissions : collect([]);
    }

    public function hasPermission($permissionName)
    {
        if ((int) $this->role_id === 1) {
            return true;
        }

        return $this->getAllPermissionsAttribute()->contains('name', $permissionName);
    }

    public function hasPermissionTo($permission)
    {
        if ((int) $this->role_id === 1) {
            return true;
        }

        return $this->role && $this->role->permissions->contains('name', $permission);
    }
}
