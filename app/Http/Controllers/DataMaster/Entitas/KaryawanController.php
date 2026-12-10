<?php

namespace App\Http\Controllers\DataMaster\Entitas;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class KaryawanController extends Controller
{
    use ApiResponse;

    private array $menu = [];

    public function __construct()
    {
        $this->menu;
        $this->title = [
            'Data Karyawan',
        ];
    }

    public function index()
    {
        $menu = [$this->title[0], $this->label[0]];

        return view('master.karyawan.index', compact('menu'));
    }

    public function getkaryawan(Request $request)
    {
        $orderBy = $request->ascending ? 'asc' : 'desc';
        $limit = $request->has('limit') && is_numeric($request->limit) && $request->limit <= 30
            ? (int) $request->limit
            : 30;

        $query = Karyawan::query()
            ->with(['toko:id,nama,singkatan'])
            ->orderBy('id', $orderBy);

        if ($request->filled('toko_id')) {
            $idToko = $request->input('toko_id');
            if (strtoupper((string) $idToko) !== 'ALL' && (int) $idToko !== 1) {
                $query->where('toko_id', $idToko);
            }
        }

        if ($request->filled('search')) {
            $searchTerm = '%'.trim(mb_strtolower($request->input('search'))).'%';

            $query->where(function ($q) use ($searchTerm) {
                $q->whereRaw('LOWER(nama) LIKE ?', [$searchTerm])
                    ->orWhereRaw('LOWER(no_hp) LIKE ?', [$searchTerm])
                    ->orWhereRaw('LOWER(alamat) LIKE ?', [$searchTerm])
                    ->orWhereHas('toko', function ($subquery) use ($searchTerm) {
                        $subquery->whereRaw('LOWER(nama) LIKE ?', [$searchTerm]);
                    });
            });
        }

        $paginatedData = $query->paginate($limit);

        if ($paginatedData->isEmpty()) {
            return response()->json([
                'status_code' => 400,
                'errors' => true,
                'message' => 'Tidak ada data',
                'data' => [],
            ], 400);
        }

        $mappedData = collect($paginatedData->items())->map(function ($item) {
            return [
                'id' => $item->id,
                'toko_id' => $item->toko_id,
                'nama_toko' => $item->toko->nama ?? '-',
                'nama' => $item->nama,
                'no_hp' => $item->no_hp ?? '-',
                'alamat' => $item->alamat ?? '-',
            ];
        });

        return response()->json([
            'data' => $mappedData,
            'status_code' => 200,
            'errors' => false,
            'message' => 'Sukses',
            'pagination' => [
                'total' => $paginatedData->total(),
                'per_page' => $paginatedData->perPage(),
                'current_page' => $paginatedData->currentPage(),
                'total_pages' => $paginatedData->lastPage(),
            ],
        ], 200);
    }

    public function getSelect(Request $request)
    {
        $limit = $request->has('limit') && is_numeric($request->limit) && $request->limit <= 50
            ? (int) $request->limit
            : 30;
        $tokoId = $request->input('toko_id');

        $query = Karyawan::query()->orderBy('nama', 'asc');

        if (! empty($tokoId) && strtoupper((string) $tokoId) !== 'ALL') {
            $query->where('toko_id', $tokoId);
        }

        if ($request->filled('search')) {
            $searchTerm = '%'.trim(mb_strtolower($request->input('search'))).'%';
            $query->whereRaw('LOWER(nama) LIKE ?', [$searchTerm]);
        }

        $paginated = $query->paginate($limit);

        $data = collect($paginated->items())->map(function ($item) {
            return [
                'id' => $item->id,
                'text' => $item->nama,
            ];
        });

        return response()->json([
            'data' => $data,
            'pagination' => [
                'more' => $paginated->hasMorePages(),
            ],
        ]);
    }

    public function post(Request $request)
    {
        try {
            $validated = $request->validate([
                'toko_id' => 'required|exists:toko,id',
                'nama' => 'required|string|max:255',
                'no_hp' => 'nullable|string|max:50',
                'alamat' => 'nullable|string|max:500',
            ], [
                'toko_id.required' => 'Nama Toko tidak boleh kosong.',
                'toko_id.exists' => 'Toko tidak ditemukan.',
                'nama.required' => 'Nama Karyawan tidak boleh kosong.',
            ]);

            DB::beginTransaction();

            $karyawan = Karyawan::create([
                'toko_id' => $validated['toko_id'],
                'nama' => $validated['nama'],
                'no_hp' => $validated['no_hp'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
                'created_by' => Auth::id(),
            ]);

            $this->saveLogAktivitas(
                logName: $this->title[0],
                subjectType: Karyawan::class,
                subjectId: $karyawan->id,
                event: 'Tambah Data',
                properties: [
                    'changes' => [
                        'new' => Arr::except($karyawan->toArray(), ['id', 'created_at', 'updated_at', 'deleted_at']),
                    ],
                ],
                description: "Karyawan {$karyawan->nama} (ID {$karyawan->id}) ditambahkan.",
                userId: Auth::id(),
                message: '(Sistem) Penambahan karyawan baru.'
            );

            DB::commit();

            return $this->success($karyawan, 201, 'Data Karyawan berhasil ditambahkan');
        } catch (ValidationException $e) {
            return $this->error(422, 'Validation Error', $e->errors());
        } catch (Throwable $th) {
            DB::rollBack();

            return $this->error(500, 'Gagal menambahkan data karyawan', $th->getMessage());
        }
    }

    public function update(Request $request)
    {
        try {
            $validated = $request->validate([
                'id' => 'required|exists:karyawan,id',
                'toko_id' => 'required|exists:toko,id',
                'nama' => 'required|string|max:255',
                'no_hp' => 'nullable|string|max:50',
                'alamat' => 'nullable|string|max:500',
            ], [
                'id.required' => 'ID Karyawan tidak ditemukan.',
                'toko_id.required' => 'Nama Toko tidak boleh kosong.',
                'nama.required' => 'Nama Karyawan tidak boleh kosong.',
            ]);

            DB::beginTransaction();

            $karyawan = Karyawan::findOrFail($validated['id']);
            $oldData = Arr::except($karyawan->toArray(), ['id', 'created_at', 'updated_at', 'deleted_at']);

            $karyawan->update([
                'toko_id' => $validated['toko_id'],
                'nama' => $validated['nama'],
                'no_hp' => $validated['no_hp'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
                'updated_by' => Auth::id(),
            ]);

            $this->saveLogAktivitas(
                logName: $this->title[0],
                subjectType: Karyawan::class,
                subjectId: $karyawan->id,
                event: 'Edit Data',
                properties: [
                    'changes' => [
                        'old' => $oldData,
                        'new' => Arr::except($karyawan->toArray(), ['id', 'created_at', 'updated_at', 'deleted_at']),
                    ],
                ],
                description: "Karyawan {$karyawan->nama} (ID {$karyawan->id}) diperbarui.",
                userId: Auth::id(),
                message: '(Sistem) Pembaruan data karyawan.'
            );

            DB::commit();

            return $this->success($karyawan, 200, 'Data Karyawan berhasil diperbarui');
        } catch (ValidationException $e) {
            return $this->error(422, 'Validation Error', $e->errors());
        } catch (Throwable $th) {
            DB::rollBack();

            return $this->error(500, 'Gagal memperbarui data karyawan', $th->getMessage());
        }
    }

    public function delete(Request $request)
    {
        try {
            $validated = $request->validate([
                'id' => 'required|exists:karyawan,id',
            ]);

            DB::beginTransaction();

            $karyawan = Karyawan::findOrFail($validated['id']);
            $oldData = Arr::except($karyawan->toArray(), ['id', 'created_at', 'updated_at', 'deleted_at']);

            $karyawan->delete();

            $this->saveLogAktivitas(
                logName: $this->title[0],
                subjectType: Karyawan::class,
                subjectId: $karyawan->id,
                event: 'Hapus Data',
                properties: [
                    'changes' => [
                        'old' => $oldData,
                    ],
                ],
                description: "Karyawan {$karyawan->nama} (ID {$karyawan->id}) dihapus.",
                userId: Auth::id(),
                message: '(Sistem) Penghapusan data karyawan.'
            );

            DB::commit();

            return $this->success(null, 200, 'Data Karyawan berhasil dihapus');
        } catch (ValidationException $e) {
            return $this->error(422, 'Validation Error', $e->errors());
        } catch (Throwable $th) {
            DB::rollBack();

            return $this->error(500, 'Gagal menghapus data karyawan', $th->getMessage());
        }
    }
}
