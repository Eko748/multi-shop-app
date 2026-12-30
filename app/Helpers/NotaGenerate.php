<?php

namespace App\Helpers;

use App\Models\PenjualanNonFisik;
use App\Models\ReturMember;
use App\Models\TransaksiKasir;
use App\Models\Toko;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NotaGenerate
{
    public static function build(int $tokoId, ?string $tanggal = null): string
    {
        $date = $tanggal
            ? Carbon::parse($tanggal)
            : Carbon::now();

        $dateKey = $date->format('Ymd');

        $toko = Toko::findOrFail($tokoId);

        if (!empty($toko->singkatan)) {
            $kodeToko = strtoupper($toko->singkatan);
        } else {
            $kodeToko = collect(explode(' ', $toko->nama))
                ->map(fn($word) => Str::substr($word, 0, 1))
                ->implode('');

            $kodeToko = strtoupper($kodeToko);
        }

        return DB::transaction(function () use ($tokoId, $date, $dateKey, $kodeToko) {

            $lastNota = TransaksiKasir::withTrashed()
                ->where('toko_id', $tokoId)
                ->whereDate('tanggal', $date->toDateString())
                ->lockForUpdate()
                ->latest('id')
                ->value('nota');

            $number = $lastNota
                ? ((int) substr($lastNota, -6)) + 1
                : 1;

            return sprintf(
                'INVTK-%s-%s-%06d',
                $kodeToko,
                $dateKey,
                $number
            );
        });
    }

    public static function nonfisik(int $tokoId, ?string $tanggal = null): string
    {
        $date = $tanggal
            ? Carbon::parse($tanggal)
            : Carbon::now();

        $dateKey = $date->format('Ymd');

        $toko = Toko::findOrFail($tokoId);

        if (!empty($toko->singkatan)) {
            $kodeToko = strtoupper($toko->singkatan);
        } else {
            $kodeToko = collect(explode(' ', $toko->nama))
                ->map(fn($word) => Str::substr($word, 0, 1))
                ->implode('');

            $kodeToko = strtoupper($kodeToko);
        }

        return DB::transaction(function () use ($tokoId, $date, $dateKey, $kodeToko) {

            $lastNota = PenjualanNonFisik::where('toko_id', $tokoId)
                ->whereDate('created_at', $date->toDateString())
                ->lockForUpdate()
                ->latest('id')
                ->value('nota');

            $number = $lastNota
                ? ((int) substr($lastNota, -4)) + 1
                : 1;

            return sprintf(
                'INVNF-%s-%s-%06d',
                $kodeToko,
                $dateKey,
                $number
            );
        });
    }

    public static function resolveKodeToko(int $tokoId): string
    {
        $toko = Toko::findOrFail($tokoId);

        if (! empty($toko->singkatan)) {
            return strtoupper($toko->singkatan);
        }

        $kodeToko = collect(explode(' ', $toko->nama))
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');

        return strtoupper($kodeToko);
    }

    public static function returMember(int $tokoId, ?string $tanggal = null): string
    {
        $date = $tanggal
            ? Carbon::parse($tanggal)
            : Carbon::now();

        $dateKey = $date->format('Ymd');
        $kodeToko = $tokoId > 0 ? self::resolveKodeToko($tokoId) : 'TOKO';

        return DB::transaction(function () use ($tokoId, $date, $dateKey, $kodeToko) {
            $lastNota = ReturMember::withTrashed()
                ->when($tokoId > 0, fn ($q) => $q->where('toko_id', $tokoId), fn ($q) => $q->whereNull('toko_id'))
                ->whereDate('tanggal', $date->toDateString())
                ->whereNotNull('nota')
                ->lockForUpdate()
                ->orderByDesc('id')
                ->value('nota');

            $number = $lastNota
                ? ((int) Str::afterLast($lastNota, '-')) + 1
                : 1;

            return sprintf(
                'INVRM-%s-%s-%06d',
                $kodeToko,
                $dateKey,
                $number
            );
        });
    }
}
