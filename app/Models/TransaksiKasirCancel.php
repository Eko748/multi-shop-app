<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiKasirCancel extends Model
{
    use HasFactory;

    protected $table = 'transaksi_kasir_cancel';

    protected $guarded = [];

    protected $casts = [
        'tanggal_transaksi' => 'datetime',
        'tanggal_hapus' => 'datetime',
        'qty' => 'integer',
        'nominal' => 'float',
    ];

    public function transaksiKasir(): BelongsTo
    {
        return $this->belongsTo(TransaksiKasir::class, 'transaksi_kasir_id', 'id')->withTrashed();
    }

    public function transaksiKasirDetail(): BelongsTo
    {
        return $this->belongsTo(TransaksiKasirDetail::class, 'transaksi_kasir_detail_id', 'id')->withTrashed();
    }

    public function toko(): BelongsTo
    {
        return $this->belongsTo(Toko::class, 'toko_id', 'id')->withTrashed();
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id', 'id')->withTrashed();
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'member_id', 'id')->withTrashed();
    }

    public function deletedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by', 'id')->withTrashed();
    }

    /**
     * Hitung status cancel nota berdasarkan perbandingan bulan transaksi dan bulan hapus.
     */
    public static function hitungStatusCancel(Carbon $tanggalTransaksi, Carbon $tanggalHapus): string
    {
        $trxMonth = $tanggalTransaksi->copy()->startOfMonth();
        $hapusMonth = $tanggalHapus->copy()->startOfMonth();

        $diffMonths = (($hapusMonth->year - $trxMonth->year) * 12) + ($hapusMonth->month - $trxMonth->month);

        if ($diffMonths <= 0) {
            return 'Bulan Ini';
        }

        if ($diffMonths === 1) {
            return 'Bulan Lalu';
        }

        return "{$diffMonths} Bulan Lalu";
    }
}
