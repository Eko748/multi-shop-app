<?php

namespace App\Http\Controllers\DataMaster\Entitas;

use App\Http\Controllers\Controller;
use App\Imports\UserImport;
use App\Models\LevelUser;
use App\Models\LoginHistory;
use App\Models\Toko;
use App\Models\User;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    use ApiResponse;
    private array $menu = [];

    public function __construct()
    {
        $this->menu;
        $this->title = [
            'Data User',
            'Tambah Data',
            'Edit Data'
        ];
    }

    public function getdatauser(Request $request)
    {
        $meta['orderBy'] = $request->ascending ? 'asc' : 'desc';
        $meta['limit'] = $request->has('limit') && $request->limit <= 30 ? $request->limit : 30;

        $query = User::query();

        $query->where('role_id', '!=', 1)
            ->where('id', '!=', $request->id_user)
            ->with(['toko', 'role'])
            ->orderBy('id', $meta['orderBy']);

        if ($request->has('toko_id')) {
            $idToko = $request->input('toko_id');
            if ($idToko != 1) {
                $query->where('toko_id', $idToko);
            }
        }

        if (!empty($request['search'])) {
            $searchTerm = trim(strtolower($request['search']));

            $query->where(function ($query) use ($searchTerm) {
                $query->orWhereRaw("LOWER(nama) LIKE ?", ["%$searchTerm%"]);
                $query->orWhereRaw("LOWER(email) LIKE ?", ["%$searchTerm%"]);

                $query->orWhereHas('toko', function ($subquery) use ($searchTerm) {
                    $subquery->whereRaw("LOWER(nama) LIKE ?", ["%$searchTerm%"]);
                });

                $query->orWhereHas('role', function ($subquery) use ($searchTerm) {
                    $subquery->whereRaw("LOWER(name) LIKE ?", ["%$searchTerm%"]);
                });
            });
        }

        $data = $query->paginate($meta['limit']);

        $paginationMeta = [
            'total' => $data->total(),
            'per_page' => $data->perPage(),
            'current_page' => $data->currentPage(),
            'total_pages' => $data->lastPage()
        ];

        $data = [
            'data' => $data->items(),
            'meta' => $paginationMeta
        ];

        if (empty($data['data'])) {
            return response()->json([
                'status_code' => 400,
                'errors' => true,
                'message' => 'Tidak ada data'
            ], 400);
        }

        $mappedData = collect($data['data'])->map(function ($item) {
            return [
                'id' => $item['id'],
                'nama_toko' => optional($item['toko'])->nama ?? 'Tidak ada',
                'toko_id' => optional($item['toko'])->id,
                'nama_level' => optional($item['role'])->name ?? 'Tidak ada',
                'role_id' => optional($item['role'])->id,
                'nama' => $item->nama,
                'username' => $item->username,
                'alamat' => $item->alamat,
                'no_hp' => $item->no_hp,
            ];
        });

        return response()->json([
            'data' => $mappedData,
            'status_code' => 200,
            'errors' => true,
            'message' => 'Sukses',
            'pagination' => $data['meta']
        ], 200);
    }

    public function index()
    {
        $menu = [$this->title[0], $this->label[0]];

        return view('master.user.index', compact('menu'));
    }

    public function profile()
    {
        $menu = ['Profile', $this->label[0]];

        return view('master.user.profile', compact('menu'));
    }

    public function post(Request $request)
    {
        if (auth()->check() && (int) auth()->user()->role_id !== 1 && (int) $request->role_id === 1) {
            return $this->error(403, 'Anda tidak memiliki izin untuk memilih role Super Admin.');
        }

        $request->validate(
            [
                'toko_id' => 'required',
                'role_id' => 'required',
                'nama' => 'required|max:255',
                'username' => [
                    'required',
                    'string',
                    'min:3',
                    'max:255',
                    Rule::unique('users', 'username')->whereNull('deleted_at'),
                ],
                'password' => ['required', 'string', 'min:6', 'regex:/[a-zA-Z]/', 'regex:/[0-9]/'],
                'alamat' => 'required|max:255',
            ],
            [
                'toko_id.required' => 'Nama Toko tidak boleh kosong.',
                'role_id.required' => 'Nama Level tidak boleh kosong.',
                'nama.required' => 'Nama tidak boleh kosong.',
                'username.required' => 'Username tidak boleh kosong.',
                'username.min' => 'Username minimal 3 karakter.',
                'username.unique' => 'Username sudah digunakan.',
                'password.required' => 'Password tidak boleh kosong.',
                'password.min' => 'Password minimal 6 karakter.',
                'password.regex' => 'Password harus mengandung minimal 1 huruf dan 1 angka.',
                'alamat.required' => 'Alamat tidak boleh kosong.',
            ]
        );

        try {
            DB::beginTransaction();

            $data = User::create([
                'toko_id' => $request->toko_id,
                'role_id' => $request->role_id,
                'nama' => $request->nama,
                'username' => $request->username,
                'password' => bcrypt($request->password),
                'alamat' => $request->alamat,
            ]);

            $this->saveLogAktivitas(
                logName: $this->title[0],
                subjectType: User::class,
                subjectId: $data->id,
                event: 'Tambah Data',
                properties: [
                    'changes' => [
                        'new' => Arr::except($data->toArray(), ['id', 'created_at', 'updated_at', 'deleted_at']),
                    ],
                ],
                description: "User {$data->nama} (ID {$data->id}) ditambahkan.",
                userId: $request->user_id ?? null,
                message: $request->message ?? '(Sistem) Penambahan user baru.'
            );

            DB::commit();
            return $this->success(null, 200, 'Data berhasil disimpan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error(500, 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    public function updateProfile(Request $request)
    {
        // ===== VALIDASI ID =====
        if (!$request->filled('id')) {
            return response()->json([
                'message' => 'ID wajib dikirim'
            ], 400);
        }

        // paksa jadi integer
        $userId = (int) $request->id;

        // ===== CARI USER =====
        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'message' => 'User tidak ditemukan',
                'debug_id' => $request->id
            ], 404);
        }

        // ===== VALIDASI =====
        $request->validate([
            'nama' => 'nullable|string',
            'username' => 'nullable|string',
            'alamat' => 'nullable|string',

            'old_password' => 'nullable',
            'new_password' => 'nullable|min:6',
            'confirm_password' => 'same:new_password',
        ]);

        // ===== UPDATE PROFILE =====
        if ($request->filled('nama')) {
            $user->nama = $request->nama;
        }

        if ($request->filled('username')) {
            $user->username = $request->username;
        }

        if ($request->filled('alamat')) {
            $user->alamat = $request->alamat;
        }

        // ===== UPDATE PASSWORD =====
        if ($request->filled('old_password') || $request->filled('new_password')) {

            if (!Hash::check($request->old_password, $user->password)) {
                return response()->json([
                    'message' => 'Password lama salah'
                ], 422);
            }

            if (!$request->filled('new_password')) {
                return response()->json([
                    'message' => 'Password baru wajib diisi'
                ], 422);
            }

            $user->password = bcrypt($request->new_password);
        }

        $user->save();

        return response()->json([
            'message' => 'Data berhasil diperbarui'
        ]);
    }

    public function update(Request $request)
    {
        if (auth()->check() && (int) auth()->user()->role_id !== 1 && (int) $request->role_id === 1) {
            return $this->error(403, 'Anda tidak memiliki izin untuk memilih role Super Admin.');
        }

        $request->validate(
            [
                'id' => 'required|exists:users,id',
                'role_id' => 'required',
                'nama' => 'required|max:255',
                'username' => [
                    'required',
                    'string',
                    'min:3',
                    'max:255',
                    Rule::unique('users', 'username')->ignore($request->id)->whereNull('deleted_at'),
                ],
                'password' => ['nullable', 'string', 'min:6', 'regex:/[a-zA-Z]/', 'regex:/[0-9]/'],
                'alamat' => 'required|max:255',
            ],
            [
                'role_id.required' => 'Nama Level tidak boleh kosong.',
                'nama.required' => 'Nama tidak boleh kosong.',
                'username.required' => 'Username tidak boleh kosong.',
                'username.min' => 'Username minimal 3 karakter.',
                'username.unique' => 'Username sudah digunakan.',
                'password.min' => 'Password minimal 6 karakter.',
                'password.regex' => 'Password harus mengandung minimal 1 huruf dan 1 angka.',
                'alamat.required' => 'Alamat tidak boleh kosong.',
            ]
        );

        try {
            DB::beginTransaction();

            $data = User::findOrFail($request->id);
            $originalData = $data->toArray();

            $updateData = [
                'role_id' => $request->role_id,
                'nama' => $request->nama,
                'username' => $request->username,
                'alamat' => $request->alamat,
            ];

            $changedData = [];
            foreach ($updateData as $key => $value) {
                $oldValue = $originalData[$key] ?? null;
                if ((string)$oldValue !== (string)$value) {
                    $changedData['old'][$key] = $oldValue;
                    $changedData['new'][$key] = $value;
                }
            }

            if (!empty($request->password)) {
                $updateData['password'] = bcrypt($request->password);
            }

            $updated = $data->update($updateData);

            if (!$updated) {
                throw new \Exception('Gagal memperbarui data user');
            }

            if (!empty($changedData)) {
                $this->saveLogAktivitas(
                    logName: $this->title[0],
                    subjectType: User::class,
                    subjectId: $data->id,
                    event: 'Edit Data',
                    properties: ['changes' => $changedData],
                    description: "User {$data->nama} (ID {$data->id}) diperbarui.",
                    userId: $request->user_id ?? null,
                    message: $request->message ?? '(Sistem) Perubahan data user.'
                );
            }

            DB::commit();

            return $this->success($updateData, 201, 'Data berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error(500, 'Internal Server Error', $e->getMessage());
        }
    }

    public function delete(Request $request)
    {
        $data = User::findOrFail($request->id);

        try {
            DB::beginTransaction();

            $originalData = Arr::except($data->toArray(), ['id', 'created_at', 'updated_at', 'deleted_at']);

            $this->saveLogAktivitas(
                logName: $this->title[0],
                subjectType: User::class,
                subjectId: $data->id,
                event: 'Hapus Data',
                properties: [
                    'changes' => [
                        'old' => $originalData,
                    ],
                ],
                description: "User {$data->nama} (ID {$data->id}) dihapus.",
                userId: $request->user_id ?? null,
                message: '(Sistem) Penghapusan data user.'
            );

            $data->delete();

            DB::commit();

            return $this->success(null, 200, 'Data berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error(500, 'Internal Server Error', $e->getMessage());
        }
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls'
        ]);

        Excel::import(new UserImport, $request->file('file'));

        return back()->with('success', 'Data berhasil diimpor!');
    }

    public function checkUsername(Request $request)
    {
        $username = trim((string) $request->query('username', ''));
        $ignoreId = $request->query('ignore_id');

        if (mb_strlen($username) < 3) {
            return response()->json([
                'status_code' => 422,
                'available' => false,
                'message' => 'Username minimal 3 karakter.',
            ], 422);
        }

        $query = User::whereRaw('LOWER(username) = ?', [strtolower($username)]);
        if (!empty($ignoreId)) {
            $query->where('id', '!=', (int) $ignoreId);
        }

        $exists = $query->exists();

        return response()->json([
            'status_code' => 200,
            'available' => !$exists,
            'message' => $exists
                ? 'Username sudah digunakan.'
                : 'Username aman digunakan.',
        ], 200);
    }

    public function loginHistory(Request $request)
    {
        if (!auth()->check() || (int) auth()->user()->role_id !== 1) {
            return response()->json([
                'status_code' => 403,
                'message' => 'Hanya Super Admin yang dapat melihat riwayat login user.',
            ], 403);
        }

        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
        ]);

        $user = User::with(['toko:id,nama', 'role:id,name'])->findOrFail($request->user_id);
        $historyResult = $this->buildLoginHistoryData((int) $user->id, $request);

        return response()->json([
            'status_code' => 200,
            'message' => 'Sukses',
            'user' => [
                'id' => $user->id,
                'nama' => $user->nama,
                'username' => $user->username,
                'toko' => optional($user->toko)->nama ?? '-',
                'role' => optional($user->role)->name ?? '-',
            ],
            'data' => $historyResult['data'],
            'pagination' => $historyResult['pagination'],
        ], 200);
    }

    public function myLoginHistory(Request $request)
    {
        if (!auth()->check()) {
            return response()->json([
                'status_code' => 401,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $historyResult = $this->buildLoginHistoryData((int) auth()->id(), $request);

        return response()->json([
            'status_code' => 200,
            'message' => 'Sukses',
            'data' => $historyResult['data'],
            'pagination' => $historyResult['pagination'],
        ], 200);
    }

    public function forceLogoutSession(Request $request)
    {
        if (!auth()->check() || (int) auth()->user()->role_id !== 1) {
            return response()->json([
                'status_code' => 403,
                'message' => 'Hanya Super Admin yang dapat melakukan logout paksa.',
            ], 403);
        }

        $request->validate([
            'login_history_id' => 'required|integer|exists:login_histories,id',
        ]);

        $history = LoginHistory::findOrFail($request->login_history_id);

        if (!empty($history->session_id)) {
            DB::table('sessions')->where('id', $history->session_id)->delete();
        }

        $history->update([
            'status' => 'force_logged_out',
            'logout_at' => Carbon::now(),
            'forced_by' => auth()->id(),
        ]);

        $this->saveLogAktivitas(
            logName: $this->title[0],
            subjectType: LoginHistory::class,
            subjectId: $history->id,
            event: 'Force Logout',
            properties: [
                'target_user_id' => $history->user_id,
                'session_id' => $history->session_id,
                'ip_address' => $history->ip_address,
            ],
            description: "Session login ID {$history->id} milik user ID {$history->user_id} di-logout paksa.",
            userId: (string) auth()->id(),
            message: '(Sistem) Force logout session.'
        );

        return response()->json([
            'status_code' => 200,
            'message' => 'Session berhasil di-logout secara paksa.',
        ], 200);
    }

    private function buildLoginHistoryData(int $targetUserId, Request $request): array
    {
        $activeSessions = DB::table('sessions')
            ->where('user_id', $targetUserId)
            ->get()
            ->keyBy('id');

        if ($activeSessions->isNotEmpty()) {
            $existingSessionIds = LoginHistory::where('user_id', $targetUserId)
                ->whereIn('session_id', $activeSessions->keys()->all())
                ->pluck('session_id')
                ->all();

            foreach ($activeSessions as $sessionId => $sessionRow) {
                if (!in_array($sessionId, $existingSessionIds, true)) {
                    LoginHistory::create([
                        'user_id' => $targetUserId,
                        'session_id' => $sessionId,
                        'ip_address' => $sessionRow->ip_address,
                        'user_agent' => $sessionRow->user_agent,
                        'device' => LoginHistory::parseDevice($sessionRow->user_agent),
                        'login_at' => Carbon::createFromTimestamp($sessionRow->last_activity, config('app.timezone')),
                        'last_activity' => Carbon::createFromTimestamp($sessionRow->last_activity, config('app.timezone')),
                        'status' => 'active',
                    ]);
                }
            }
        }

        $currentSessionId = $request->hasSession() ? $request->session()->getId() : null;
        $perPage = (int) $request->input('limit', 10);
        if ($perPage < 1 || $perPage > 50) {
            $perPage = 10;
        }

        $paginator = LoginHistory::with(['forcedByUser:id,nama'])
            ->where('user_id', $targetUserId)
            ->orderByDesc('login_at')
            ->orderByDesc('id')
            ->paginate($perPage);

        $data = collect($paginator->items())
            ->map(function (LoginHistory $item) use ($activeSessions, $currentSessionId) {
                $sessionRow = $item->session_id ? ($activeSessions[$item->session_id] ?? null) : null;
                $isSessionAlive = $sessionRow !== null;

                $effectiveStatus = $item->status;
                if ($effectiveStatus === 'active' && !$isSessionAlive) {
                    $effectiveStatus = 'expired';
                }

                $lastActivity = $isSessionAlive
                    ? Carbon::createFromTimestamp($sessionRow->last_activity, config('app.timezone'))
                    : $item->last_activity;

                return [
                    'id' => $item->id,
                    'session_id' => $item->session_id,
                    'ip_address' => $item->ip_address ?? '-',
                    'device' => $item->device ?: LoginHistory::parseDevice($item->user_agent),
                    'user_agent' => $item->user_agent ?? '-',
                    'latitude' => $item->latitude,
                    'longitude' => $item->longitude,
                    'location_name' => $item->location_name,
                    'login_at' => $item->login_at ? $item->login_at->format('d-m-Y H:i:s') : '-',
                    'last_activity' => $lastActivity ? $lastActivity->format('d-m-Y H:i:s') : '-',
                    'logout_at' => $item->logout_at ? $item->logout_at->format('d-m-Y H:i:s') : '-',
                    'status' => $effectiveStatus,
                    'is_active' => $effectiveStatus === 'active',
                    'is_current_session' => $currentSessionId !== null && $item->session_id === $currentSessionId,
                    'forced_by_name' => optional($item->forcedByUser)->nama,
                ];
            })
            ->values()
            ->all();

        return [
            'data' => $data,
            'pagination' => [
                'total' => $paginator->total(),
                'per_page' => $paginator->perPage(),
                'current_page' => $paginator->currentPage(),
                'total_pages' => $paginator->lastPage(),
                'from' => $paginator->firstItem() ?? 0,
                'to' => $paginator->lastItem() ?? 0,
            ],
        ];
    }
}
