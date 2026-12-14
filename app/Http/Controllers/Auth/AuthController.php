<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\ActivityLogger;
use App\Http\Controllers\Controller;
use App\Models\LoginHistory;
use App\Models\Toko;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        if (!is_numeric($request->input('latitude')) || !is_numeric($request->input('longitude'))) {
            return response()->json([
                'status_code' => 422,
                'error' => true,
                'message' => 'Akses lokasi (Geolocation) wajib diaktifkan untuk melakukan login.',
            ], 422);
        }

        $latitude = (float) $request->input('latitude');
        $longitude = (float) $request->input('longitude');
        if ($latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180) {
            return response()->json([
                'status_code' => 422,
                'error' => true,
                'message' => 'Koordinat lokasi tidak valid. Pastikan Geolocation aktif dengan benar.',
            ], 422);
        }

        $credentials = $request->only('username', 'password');

        ActivityLogger::log('Login', []);

        if (Auth::attempt($credentials)) {
            try {
                // Regenerate session ID dan Token CSRF
                $request->session()->regenerate();
                $newCsrfToken = csrf_token(); // Ambil token CSRF terbaru setelah regenerate

                $user = Auth::user();

                $user->update([
                    'ip_login' => $request->ip(),
                    'last_activity' => Carbon::now(),
                ]);

                $latitude = is_numeric($request->input('latitude')) ? (float) $request->input('latitude') : null;
                $longitude = is_numeric($request->input('longitude')) ? (float) $request->input('longitude') : null;
                $geo = LoginHistory::reverseGeocode($latitude, $longitude);

                LoginHistory::create([
                    'user_id' => $user->id,
                    'session_id' => $request->session()->getId(),
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'device' => LoginHistory::parseDevice($request->userAgent()),
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'location_name' => $geo['full'],
                    'login_at' => Carbon::now(),
                    'last_activity' => Carbon::now(),
                    'status' => 'active',
                ]);

                if (!empty($geo['short'])) {
                    session([
                        'user_location_name' => $geo['short'],
                        'user_location_full' => $geo['full'],
                    ]);
                } else {
                    session()->forget(['user_location_name', 'user_location_full']);
                }

                // Cek jika role user memiliki izin pindah toko
                if ($user->canSwitchToko()) {
                    $daftarToko = Toko::select('id', 'nama', 'singkatan', 'alamat', 'mitra', 'parent_id')->get();

                    if ($daftarToko->count() > 1) {
                        // TANDAI BAHWA USER BELUM MEMILIH TOKO
                        session(['active_toko_id' => null]);
                        session(['pending_toko_selection' => true]);

                        return response()->json([
                            'status_code' => 200,
                            'error' => false,
                            'message' => "Silakan pilih toko",
                            'new_csrf_token' => $newCsrfToken, // Send token ke frontend
                            'data' => [
                                'show_toko_selection' => true,
                                'daftar_toko' => $daftarToko,
                                'route_redirect' => route('dashboard.index')
                            ]
                        ], 200);
                    } else {
                        session(['active_toko_id' => $daftarToko->first()->id ?? $user->toko_id]);
                        session()->forget('pending_toko_selection');
                    }
                } else {
                    session(['active_toko_id' => $user->toko_id]);
                    session()->forget('pending_toko_selection');
                }

                $route = route('dashboard.index');
                if (isset($user->nama_level) && $user->nama_level == 'petugas') {
                    $route = url('/petugas/dashboard');
                }

                return response()->json([
                    'status_code' => 200,
                    'error' => false,
                    'message' => "Successfully",
                    'new_csrf_token' => $newCsrfToken, // Send token ke frontend
                    'data' => [
                        'show_toko_selection' => false,
                        'route_redirect' => $route
                    ]
                ], 200);

            } catch (\Exception $e) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return response()->json([
                    'status_code' => 500,
                    'error' => true,
                    'message' => "Terjadi kesalahan server: " . $e->getMessage(),
                ], 500);
            }
        } else {
            return response()->json([
                'status_code' => 300,
                'error' => true,
                'message' => "Username atau password salah",
            ], 300);
        }
    }

    public function selectToko(Request $request)
    {
        $user = Auth::user();
        if (! $user || ! $user->canSwitchToko()) {
            return response()->json([
                'status_code' => 403,
                'error' => true,
                'message' => 'Anda tidak memiliki izin untuk memilih toko.',
            ], 403);
        }

        $request->validate([
            'toko_id' => 'required'
        ]);

        // Tentukan singkatan berdasarkan pilihan toko
        if ($request->toko_id === 'ALL') {
            $singkatan = 'ALL';
        } else {
            // Cari toko yang dipilih di database
            $toko = \App\Models\Toko::find($request->toko_id);
            $singkatan = $toko ? $toko->singkatan : null;
        }

        // Simpan active_toko_id & singkatannya ke session
        session([
            'active_toko_id'        => $request->toko_id,
            'active_toko_singkatan' => $singkatan
        ]);

        session()->forget('pending_toko_selection');

        return response()->json([
            'status_code'    => 200,
            'error'          => false,
            'message'        => 'Toko berhasil dipilih',
            'route_redirect' => route('dashboard.index')
        ]);
    }

    public function postCancelLogin(Request $request)
    {
        $this->markSessionLoggedOut($request);
        Auth::logout();

        $request->session()->forget([
            'active_toko_id',
            'pending_toko_selection',
            'daftar_toko'
        ]);

        $request->session()->regenerateToken();

        return response()->json([
            'status_code' => 200,
            'message' => 'Login dibatalkan.',
            'new_csrf_token' => csrf_token()
        ]);
    }

    public function cancelLogin(Request $request)
    {
        $this->markSessionLoggedOut($request);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['status' => 'logged_out']);
    }

    public function switchToko(Request $request)
    {
        $user = Auth::user();
        if (! $user || ! $user->canSwitchToko()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki izin untuk pindah toko.',
            ], 403);
        }

        $tokoId = $request->input('toko_id');

        if ($tokoId === 'ALL') {
            session(['active_toko_id' => 'ALL', 'active_toko_singkatan' => 'ALL']);
        } else {
            $toko = \App\Models\Toko::findOrFail($tokoId);
            session(['active_toko_id' => $toko->id, 'active_toko_singkatan' => $toko->singkatan]);
        }

        return response()->json(['success' => true]);
    }

    public function dashboard()
    {
        $menu = ['Dashboard'];
        $toko = Toko::all();
        $title = 'Dashboard';

        return view('dashboard', compact('menu', 'title', 'toko'));
    }

    public function logout(Request $request)
    {
        $this->markSessionLoggedOut($request);
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function markSessionLoggedOut(Request $request): void
    {
        $sessionId = $request->session()->getId();
        if (!empty($sessionId)) {
            LoginHistory::where('session_id', $sessionId)
                ->where('status', 'active')
                ->update([
                    'status' => 'logged_out',
                    'logout_at' => Carbon::now(),
                ]);
        }
    }

    public function index(Request $request)
    {
        $menu = ['Dashboard'];
        $toko = Toko::where('id', '!=', 1)->get();

        return view('dashboard', compact('menu', 'toko'));
    }
}
