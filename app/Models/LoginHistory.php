<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Http;

class LoginHistory extends Model
{
    protected $table = 'login_histories';

    protected $guarded = [];

    protected $casts = [
        'login_at' => 'datetime',
        'logout_at' => 'datetime',
        'last_activity' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function forcedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'forced_by');
    }

    /**
     * Parse a concise browser/OS label from a User-Agent string.
     */
    public static function parseDevice(?string $userAgent): string
    {
        if (empty($userAgent)) {
            return 'Tidak Diketahui';
        }

        $os = 'OS Lainnya';
        if (preg_match('/Windows NT/i', $userAgent)) {
            $os = 'Windows';
        } elseif (preg_match('/Android/i', $userAgent)) {
            $os = 'Android';
        } elseif (preg_match('/iPhone|iPad|iPod/i', $userAgent)) {
            $os = 'iOS';
        } elseif (preg_match('/Macintosh|Mac OS X/i', $userAgent)) {
            $os = 'macOS';
        } elseif (preg_match('/Linux/i', $userAgent)) {
            $os = 'Linux';
        }

        $browser = 'Browser Lainnya';
        if (preg_match('/Edg\//i', $userAgent)) {
            $browser = 'Edge';
        } elseif (preg_match('/OPR\/|Opera/i', $userAgent)) {
            $browser = 'Opera';
        } elseif (preg_match('/Chrome\//i', $userAgent)) {
            $browser = 'Chrome';
        } elseif (preg_match('/Firefox\//i', $userAgent)) {
            $browser = 'Firefox';
        } elseif (preg_match('/Safari\//i', $userAgent)) {
            $browser = 'Safari';
        }

        return "{$browser} ({$os})";
    }

    /**
     * Reverse-geocode lat/long into a concise Indonesian locality name.
     * Returns ['short' => 'Plumbon', 'full' => 'Plumbon, Cirebon'] or null values on failure.
     */
    public static function reverseGeocode(?float $latitude, ?float $longitude): array
    {
        if ($latitude === null || $longitude === null) {
            return ['short' => null, 'full' => null];
        }

        try {
            $response = Http::timeout(4)
                ->withHeaders([
                    'User-Agent' => config('app.name', 'GSS') . '/1.0',
                    'Accept-Language' => 'id,en',
                ])
                ->get('https://nominatim.openstreetmap.org/reverse', [
                    'format' => 'jsonv2',
                    'lat' => $latitude,
                    'lon' => $longitude,
                    'zoom' => 14,
                    'addressdetails' => 1,
                ]);

            if ($response->successful()) {
                $data = $response->json();
                $address = $data['address'] ?? [];

                $primary = $address['village']
                    ?? $address['suburb']
                    ?? $address['town']
                    ?? $address['city_district']
                    ?? $address['district']
                    ?? $address['municipality']
                    ?? $address['city']
                    ?? $address['county']
                    ?? $address['state']
                    ?? null;

                $secondary = $address['city']
                    ?? $address['county']
                    ?? $address['regency']
                    ?? $address['state']
                    ?? null;

                $parts = array_values(array_unique(array_filter([$primary, $secondary])));
                $full = !empty($parts)
                    ? implode(', ', $parts)
                    : ($data['name'] ?? ($data['display_name'] ?? null));

                return [
                    'short' => $primary ?: $full,
                    'full' => $full,
                ];
            }
        } catch (\Throwable $e) {
            // Abaikan jika layanan geocode gagal/timeout agar proses login tetap lancar.
        }

        return ['short' => null, 'full' => null];
    }
}
