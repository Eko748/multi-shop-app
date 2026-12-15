<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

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

        $latKey = number_format(round($latitude, 3), 3, '.', '');
        $lonKey = number_format(round($longitude, 3), 3, '.', '');
        $cacheKey = "reverse_geocode:{$latKey}:{$lonKey}";

        $cached = Cache::get($cacheKey);
        if (is_array($cached) && ! empty($cached['full'])) {
            return $cached;
        }

        $providers = [
            ['nominatim', fn (float $lat, float $lon) => self::reverseGeocodeNominatim($lat, $lon)],
            ['bigdatacloud', fn (float $lat, float $lon) => self::reverseGeocodeBigDataCloud($lat, $lon)],
            ['photon', fn (float $lat, float $lon) => self::reverseGeocodePhoton($lat, $lon)],
            ['arcgis', fn (float $lat, float $lon) => self::reverseGeocodeArcGis($lat, $lon)],
        ];
        shuffle($providers);

        foreach ($providers as [$name, $provider]) {
            $cooldownKey = "reverse_geocode_cooldown:{$name}";
            if (Cache::has($cooldownKey)) {
                continue;
            }

            $result = $provider($latitude, $longitude);
            if ($result && ! empty($result['full'])) {
                Cache::put($cacheKey, $result, now()->addDays(7));

                return $result;
            }

            Cache::put($cooldownKey, true, now()->addMinutes(2));
        }

        $historyFallback = self::reverseGeocodeFromHistory($latitude, $longitude);
        if ($historyFallback) {
            Cache::put($cacheKey, $historyFallback, now()->addMinutes(10));

            return $historyFallback;
        }

        return ['short' => null, 'full' => null];
    }

    private static function reverseGeocodeFromHistory(float $latitude, float $longitude): ?array
    {
        $nearby = self::query()
            ->whereNotNull('location_name')
            ->where('location_name', '!=', '')
            ->whereBetween('latitude', [$latitude - 0.015, $latitude + 0.015])
            ->whereBetween('longitude', [$longitude - 0.015, $longitude + 0.015])
            ->orderByDesc('id')
            ->first(['location_name']);

        if (! $nearby || empty($nearby->location_name)) {
            return null;
        }

        $full = trim($nearby->location_name);
        $short = trim(explode(',', $full)[0] ?? $full);

        return [
            'short' => $short ?: $full,
            'full' => $full,
        ];
    }

    private static function formatGeocodeResult(?string $primary, ?string $secondary, ?string $fallback = null): ?array
    {
        $parts = array_values(array_unique(array_filter([$primary, $secondary])));
        $full = ! empty($parts) ? implode(', ', $parts) : $fallback;

        if (empty($full)) {
            return null;
        }

        return [
            'short' => $primary ?: $full,
            'full' => $full,
        ];
    }

    private static function reverseGeocodeNominatim(float $latitude, float $longitude): ?array
    {
        try {
            $appName = config('app.name', 'GSS');
            $appUrl = config('app.url', 'http://localhost');

            $response = Http::timeout(5)
                ->withHeaders([
                    'User-Agent' => "{$appName}/1.0 ({$appUrl})",
                    'Accept-Language' => 'id,en',
                ])
                ->get('https://nominatim.openstreetmap.org/reverse', [
                    'format' => 'jsonv2',
                    'lat' => $latitude,
                    'lon' => $longitude,
                    'zoom' => 14,
                    'addressdetails' => 1,
                ]);

            if (! $response->successful()) {
                Log::warning('Nominatim reverse geocode gagal', [
                    'status' => $response->status(),
                    'lat' => $latitude,
                    'lon' => $longitude,
                ]);

                return null;
            }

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

            return self::formatGeocodeResult(
                $primary,
                $secondary,
                $data['name'] ?? ($data['display_name'] ?? null)
            );
        } catch (\Throwable $e) {
            Log::warning('Nominatim reverse geocode exception', [
                'message' => $e->getMessage(),
                'lat' => $latitude,
                'lon' => $longitude,
            ]);

            return null;
        }
    }

    private static function reverseGeocodeBigDataCloud(float $latitude, float $longitude): ?array
    {
        try {
            $response = Http::timeout(5)
                ->get('https://api.bigdatacloud.net/data/reverse-geocode-client', [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'localityLanguage' => 'id',
                ]);

            if (! $response->successful()) {
                Log::warning('BigDataCloud reverse geocode gagal', [
                    'status' => $response->status(),
                    'lat' => $latitude,
                    'lon' => $longitude,
                ]);

                return null;
            }

            $data = $response->json();
            $primary = ! empty($data['locality']) ? $data['locality'] : ($data['city'] ?? null);
            $secondary = ! empty($data['city']) ? $data['city'] : ($data['principalSubdivision'] ?? null);

            return self::formatGeocodeResult($primary, $secondary);
        } catch (\Throwable $e) {
            Log::warning('BigDataCloud reverse geocode exception', [
                'message' => $e->getMessage(),
                'lat' => $latitude,
                'lon' => $longitude,
            ]);

            return null;
        }
    }

    private static function reverseGeocodePhoton(float $latitude, float $longitude): ?array
    {
        try {
            $response = Http::timeout(5)
                ->get('https://photon.komoot.io/reverse', [
                    'lat' => $latitude,
                    'lon' => $longitude,
                ]);

            if (! $response->successful()) {
                Log::warning('Photon reverse geocode gagal', [
                    'status' => $response->status(),
                    'lat' => $latitude,
                    'lon' => $longitude,
                ]);

                return null;
            }

            $props = $response->json('features.0.properties') ?? [];
            $primary = $props['locality']
                ?? $props['district']
                ?? $props['city']
                ?? $props['county']
                ?? $props['name']
                ?? null;
            $secondary = $props['city']
                ?? $props['county']
                ?? $props['state']
                ?? null;

            return self::formatGeocodeResult($primary, $secondary, $props['name'] ?? null);
        } catch (\Throwable $e) {
            Log::warning('Photon reverse geocode exception', [
                'message' => $e->getMessage(),
                'lat' => $latitude,
                'lon' => $longitude,
            ]);

            return null;
        }
    }

    private static function reverseGeocodeArcGis(float $latitude, float $longitude): ?array
    {
        try {
            $response = Http::timeout(5)
                ->get('https://geocode.arcgis.com/arcgis/rest/services/World/GeocodeServer/reverseGeocode', [
                    'f' => 'json',
                    'location' => "{$longitude},{$latitude}",
                    'langCode' => 'id',
                ]);

            if (! $response->successful()) {
                Log::warning('ArcGIS reverse geocode gagal', [
                    'status' => $response->status(),
                    'lat' => $latitude,
                    'lon' => $longitude,
                ]);

                return null;
            }

            $address = $response->json('address') ?? [];
            $primary = ! empty($address['District'])
                ? $address['District']
                : (! empty($address['Neighborhood']) ? $address['Neighborhood'] : ($address['City'] ?? null));
            $secondary = ! empty($address['Subregion'])
                ? $address['Subregion']
                : (! empty($address['City']) ? $address['City'] : ($address['Region'] ?? null));

            return self::formatGeocodeResult(
                $primary,
                $secondary,
                $address['ShortLabel'] ?? ($address['LongLabel'] ?? null)
            );
        } catch (\Throwable $e) {
            Log::warning('ArcGIS reverse geocode exception', [
                'message' => $e->getMessage(),
                'lat' => $latitude,
                'lon' => $longitude,
            ]);

            return null;
        }
    }
}
