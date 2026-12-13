<?php

namespace App\Services;

use App\Models\District;
use App\Models\Regency;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class NominatimService
{
    /**
     * Reverse geocode latitude/longitude using Nominatim and map to Lampung Regency & District master data.
     *
     * @return array{
     *   detected: bool,
     *   regency_id: int|null,
     *   regency_name: string|null,
     *   district_id: int|null,
     *   district_name: string|null,
     *   suggested_address: string|null,
     *   raw_location: string|null,
     *   message: string
     * }
     */
    public function reverseGeocodeToLampung(float $lat, float $lng): array
    {
        $cacheKey = sprintf('nominatim_lampung_%s_%s', number_format($lat, 4, '.', ''), number_format($lng, 4, '.', ''));

        return Cache::remember($cacheKey, now()->addMinutes(15), function () use ($lat, $lng) {
            try {
                $response = Http::timeout((int) config('roadresq.nominatim.timeout', 8))
                    ->withHeaders([
                        'User-Agent' => (string) config('roadresq.nominatim.user_agent'),
                        'Accept-Language' => 'id,en;q=0.5',
                    ])
                    ->get(config('roadresq.nominatim.base_url').'/reverse', [
                        'format' => 'jsonv2',
                        'lat' => $lat,
                        'lon' => $lng,
                        'addressdetails' => 1,
                        'zoom' => 14,
                    ]);

                if (! $response->successful()) {
                    return $this->emptyResult('Layanan deteksi wilayah sedang tidak tersedia. Silakan pilih Kabupaten/Kota dan Kecamatan secara manual.');
                }

                $payload = $response->json();
                $address = $payload['address'] ?? [];
                $displayName = $payload['display_name'] ?? null;

                $matchedRegency = $this->matchRegency($address);
                $matchedDistrict = $this->matchDistrict($address, $matchedRegency);

                if ($matchedDistrict && ! $matchedRegency) {
                    $matchedRegency = $matchedDistrict->regency;
                }

                if ($matchedRegency && $matchedDistrict) {
                    return [
                        'detected' => true,
                        'regency_id' => $matchedRegency->id,
                        'regency_name' => $matchedRegency->name,
                        'district_id' => $matchedDistrict->id,
                        'district_name' => $matchedDistrict->name,
                        'suggested_address' => $displayName,
                        'raw_location' => $displayName,
                        'message' => "Wilayah terdeteksi otomatis: {$matchedDistrict->name}, {$matchedRegency->name}.",
                    ];
                }

                if ($matchedRegency) {
                    return [
                        'detected' => false,
                        'regency_id' => $matchedRegency->id,
                        'regency_name' => $matchedRegency->name,
                        'district_id' => null,
                        'district_name' => null,
                        'suggested_address' => $displayName,
                        'raw_location' => $displayName,
                        'message' => "Kabupaten/Kota terdeteksi ({$matchedRegency->name}), silakan pilih Kecamatan secara manual.",
                    ];
                }

                return [
                    'detected' => false,
                    'regency_id' => null,
                    'regency_name' => null,
                    'district_id' => null,
                    'district_name' => null,
                    'suggested_address' => $displayName,
                    'raw_location' => $displayName,
                    'message' => 'Kecamatan di Provinsi Lampung belum terdeteksi otomatis dari titik ini. Silakan pilih Kabupaten/Kota dan Kecamatan secara manual.',
                ];
            } catch (Throwable) {
                return $this->emptyResult('Tidak dapat menghubungi layanan Nominatim. Silakan pilih Kabupaten/Kota dan Kecamatan secara manual.');
            }
        });
    }

    private function matchRegency(array $address): ?Regency
    {
        $candidates = array_filter([
            $address['city'] ?? null,
            $address['county'] ?? null,
            $address['regency'] ?? null,
            $address['municipality'] ?? null,
            $address['state_district'] ?? null,
        ]);

        if ($candidates === []) {
            return null;
        }

        $regencies = Regency::active()->get();

        foreach ($candidates as $raw) {
            $norm = $this->normalizeRegionName((string) $raw);
            foreach ($regencies as $regency) {
                $regNorm = $this->normalizeRegionName($regency->name);
                if ($norm === $regNorm || str_contains($norm, $regNorm) || str_contains($regNorm, $norm)) {
                    return $regency;
                }
            }
        }

        return null;
    }

    private function matchDistrict(array $address, ?Regency $regency): ?District
    {
        $candidates = array_filter([
            $address['city_district'] ?? null,
            $address['suburb'] ?? null,
            $address['municipality'] ?? null,
            $address['district'] ?? null,
            $address['town'] ?? null,
            $address['village'] ?? null,
            $address['county'] ?? null,
        ]);

        if ($candidates === []) {
            return null;
        }

        $query = District::query()->with('regency')->active();
        if ($regency) {
            $query->where('regency_id', $regency->id);
        }
        $districts = $query->get();

        // Pass 1: exact normalized match
        foreach ($candidates as $raw) {
            $norm = $this->normalizeRegionName((string) $raw);
            foreach ($districts as $district) {
                if ($norm === $this->normalizeRegionName($district->name)) {
                    return $district;
                }
            }
        }

        // Pass 2: fuzzy/compact match (e.g. "Tanjungkarang Pusat" vs "Tanjung Karang Pusat")
        foreach ($candidates as $raw) {
            $compact = str_replace(' ', '', $this->normalizeRegionName((string) $raw));
            foreach ($districts as $district) {
                $distCompact = str_replace(' ', '', $this->normalizeRegionName($district->name));
                if ($compact === $distCompact) {
                    return $district;
                }
            }
        }

        return null;
    }

    private function normalizeRegionName(string $name): string
    {
        $lower = mb_strtolower(trim($name));
        $lower = preg_replace('/^(kabupaten|kab\.?|kota|kecamatan|kec\.?)\s+/u', '', $lower) ?? $lower;
        $lower = preg_replace('/\s+/u', ' ', $lower) ?? $lower;

        return trim($lower);
    }

    private function emptyResult(string $message): array
    {
        return [
            'detected' => false,
            'regency_id' => null,
            'regency_name' => null,
            'district_id' => null,
            'district_name' => null,
            'suggested_address' => null,
            'raw_location' => null,
            'message' => $message,
        ];
    }
}
