<?php

namespace App\Console\Commands;

use App\Models\Barang;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RenameBarangCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'barang:rename
                            {from=Tombol Luar : Teks lama pada nama barang (case-insensitive)}
                            {to=TOM L : Teks pengganti pada nama barang}
                            {--dry-run : Hanya tampilkan pratinjau tanpa menyimpan perubahan}
                            {--with-trashed : Sertakan data barang yang sudah dihapus (soft delete)}
                            {--force : Lewati konfirmasi sebelum menyimpan perubahan}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mengubah teks tertentu pada nama barang secara otomatis (default: "Tombol Luar" -> "TOM L")';

    public function handle(): int
    {
        $from = trim((string) $this->argument('from'));
        $to = trim((string) $this->argument('to'));
        $dryRun = (bool) $this->option('dry-run');
        $withTrashed = (bool) $this->option('with-trashed');
        $force = (bool) $this->option('force');

        if ($from === '') {
            $this->error('Argumen "from" tidak boleh kosong.');

            return self::FAILURE;
        }

        $query = Barang::query();
        if ($withTrashed) {
            $query->withTrashed();
        }

        $searchPattern = '%'.mb_strtolower($from).'%';
        $items = $query->whereRaw('LOWER(nama) LIKE ?', [$searchPattern])
            ->orderBy('id')
            ->get(['id', 'nama']);

        $pattern = '/'.preg_quote($from, '/').'/iu';
        $changes = [];

        foreach ($items as $item) {
            $oldName = (string) $item->nama;
            $newName = preg_replace($pattern, $to, $oldName);
            $newName = trim((string) preg_replace('/\s+/', ' ', (string) $newName));

            if ($newName !== $oldName) {
                $changes[] = [
                    'id' => $item->id,
                    'old' => $oldName,
                    'new' => $newName,
                ];
            }
        }

        $total = count($changes);

        if ($total === 0) {
            $this->info("Tidak ada data barang yang mengandung \"{$from}\".");

            return self::SUCCESS;
        }

        $this->info("Ditemukan {$total} barang yang akan diubah (\"{$from}\" -> \"{$to}\"):");

        $preview = array_slice($changes, 0, 50);
        $this->table(
            ['ID', 'Nama Lama', 'Nama Baru'],
            array_map(fn ($row) => [$row['id'], $row['old'], $row['new']], $preview)
        );

        if ($total > 50) {
            $this->line('... dan '.($total - 50).' barang lainnya.');
        }

        if ($dryRun) {
            $this->warn('Mode --dry-run aktif: tidak ada data yang diubah.');

            return self::SUCCESS;
        }

        if (! $force && ! $this->confirm("Lanjutkan mengubah {$total} nama barang ini?")) {
            $this->line('Proses dibatalkan.');

            return self::SUCCESS;
        }

        DB::transaction(function () use ($changes) {
            foreach ($changes as $row) {
                Barang::withTrashed()
                    ->where('id', $row['id'])
                    ->update(['nama' => $row['new']]);
            }
        });

        $this->info("Berhasil mengubah {$total} nama barang.");

        return self::SUCCESS;
    }
}
