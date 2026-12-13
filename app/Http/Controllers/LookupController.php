<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\InfrastructureCategory;
use App\Models\Regency;
use App\Services\NominatimService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LookupController extends Controller
{
    public function __construct(
        private readonly NominatimService $nominatim,
    ) {}

    public function districts(Regency $regency): JsonResponse
    {
        $districts = District::query()
            ->where('regency_id', $regency->id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'regency_id', 'code', 'name']);

        return response()->json(['data' => $districts]);
    }

    public function damages(InfrastructureCategory $category): JsonResponse
    {
        if (! $category->is_active) {
            return response()->json(['data' => []]);
        }

        $damages = $category->activeDamageCategories()
            ->get(['id', 'infrastructure_category_id', 'name', 'description']);

        return response()->json(['data' => $damages]);
    }

    public function reverseGeocode(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $result = $this->nominatim->reverseGeocodeToLampung(
            (float) $validated['lat'],
            (float) $validated['lng']
        );

        return response()->json($result);
    }
}
