<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DamageCategory;
use App\Models\InfrastructureCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = InfrastructureCategory::query()
            ->with(['damageCategories' => fn ($q) => $q->orderBy('name')])
            ->orderBy('name')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function storeInfrastructure(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:infrastructure_categories,name'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        InfrastructureCategory::create([
            'name' => trim($validated['name']),
            'description' => $validated['description'] ? trim($validated['description']) : null,
            'is_active' => true,
        ]);

        return back()->with('success', 'Kategori infrastruktur berhasil ditambahkan.');
    }

    public function toggleInfrastructure(InfrastructureCategory $category): RedirectResponse
    {
        $category->update(['is_active' => ! $category->is_active]);

        return back()->with('success', "Status kategori {$category->name} diperbarui. Histori laporan lama tetap terjaga.");
    }

    public function storeDamage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'infrastructure_category_id' => ['required', 'integer', 'exists:infrastructure_categories,id'],
            'name' => [
                'required',
                'string',
                'max:120',
                Rule::unique('damage_categories', 'name')->where('infrastructure_category_id', $request->input('infrastructure_category_id')),
            ],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        DamageCategory::create([
            'infrastructure_category_id' => (int) $validated['infrastructure_category_id'],
            'name' => trim($validated['name']),
            'description' => $validated['description'] ? trim($validated['description']) : null,
            'is_active' => true,
        ]);

        return back()->with('success', 'Jenis kerusakan berhasil ditambahkan.');
    }

    public function toggleDamage(DamageCategory $damage): RedirectResponse
    {
        $damage->update(['is_active' => ! $damage->is_active]);

        return back()->with('success', "Status jenis kerusakan {$damage->name} diperbarui.");
    }
}
