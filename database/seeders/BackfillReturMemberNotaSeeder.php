<?php

namespace Database\Seeders;

use App\Helpers\NotaGenerate;
use App\Models\ReturMember;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BackfillReturMemberNotaSeeder extends Seeder
{
    /**
     * Isi kolom nota pada data retur_member lama yang belum memiliki nomor nota.
     */
    public function run(): void
    {
        DB::transaction(function () {
            $counters = [];

            ReturMember::withTrashed()
                ->whereNull('nota')
                ->orderBy('tanggal')
                ->orderBy('id')
                ->chunkById(200, function ($records) use (&$counters) {
                    foreach ($records as $retur) {
                        $date = $retur->tanggal
                            ? Carbon::parse($retur->tanggal)
                            : ($retur->created_at ? Carbon::parse($retur->created_at) : Carbon::now());

                        $dateKey = $date->format('Ymd');
                        $tokoId = (int) ($retur->toko_id ?? 0);
                        $kodeToko = $tokoId > 0
                            ? NotaGenerate::resolveKodeToko($tokoId)
                            : 'TOKO';

                        $groupKey = "{$tokoId}|{$dateKey}";

                        if (! isset($counters[$groupKey])) {
                            $lastNota = ReturMember::withTrashed()
                                ->when($tokoId > 0, fn ($q) => $q->where('toko_id', $tokoId), fn ($q) => $q->whereNull('toko_id'))
                                ->whereDate('tanggal', $date->toDateString())
                                ->whereNotNull('nota')
                                ->orderByDesc('id')
                                ->value('nota');

                            $counters[$groupKey] = $lastNota
                                ? ((int) Str::afterLast($lastNota, '-'))
                                : 0;
                        }

                        $counters[$groupKey]++;

                        $retur->nota = sprintf(
                            'INVRM-%s-%s-%06d',
                            $kodeToko,
                            $dateKey,
                            $counters[$groupKey]
                        );
                        $retur->saveQuietly();
                    }
                });
        });
    }
}
