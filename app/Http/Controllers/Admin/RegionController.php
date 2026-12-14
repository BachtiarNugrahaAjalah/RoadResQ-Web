<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Regency;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegionController extends Controller
{
    public function index(Request $request): View
    {
        $selectedRegencyId = $request->query('regency_id');
        $search = $request->query('q');

        $regencies = Regency::query()
            ->withCount('districts')
            ->orderBy('name')
            ->get();

        $districts = District::query()
            ->with(['regency', 'activeSupervisors'])
            ->when($selectedRegencyId, fn ($q) => $q->where('regency_id', (int) $selectedRegencyId))
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('regency_id')
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        return view('admin.regions.index', compact(
            'regencies', 'districts', 'selectedRegencyId', 'search'
        ));
    }

    public function storeRegency(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:regencies,code'],
            'name' => ['required', 'string', 'max:120'],
        ]);

        Regency::create([
            'code' => trim($validated['code']),
            'name' => trim($validated['name']),
            'is_active' => true,
        ]);

        return back()->with('success', 'Kabupaten/Kota berhasil ditambahkan.');
    }

    public function toggleRegency(Regency $regency): RedirectResponse
    {
        $regency->update(['is_active' => ! $regency->is_active]);

        return back()->with('success', "Status {$regency->name} diperbarui.");
    }

    public function storeDistrict(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'regency_id' => ['required', 'integer', 'exists:regencies,id'],
            'code' => ['required', 'string', 'max:20', 'unique:districts,code'],
            'name' => ['required', 'string', 'max:120'],
        ]);

        District::create([
            'regency_id' => (int) $validated['regency_id'],
            'code' => trim($validated['code']),
            'name' => trim($validated['name']),
            'is_active' => true,
        ]);

        return back()->with('success', 'Kecamatan berhasil ditambahkan.');
    }

    public function toggleDistrict(District $district): RedirectResponse
    {
        $district->update(['is_active' => ! $district->is_active]);

        return back()->with('success', "Status Kecamatan {$district->name} diperbarui.");
    }
}
