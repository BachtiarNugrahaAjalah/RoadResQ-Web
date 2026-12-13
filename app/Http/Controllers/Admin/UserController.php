<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Regency;
use App\Models\User;
use App\Services\ReportWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        private readonly ReportWorkflowService $workflow,
    ) {}

    public function index(Request $request): View
    {
        $roleFilter = $request->query('role');
        $search = $request->query('q');

        $users = User::query()
            ->with('district.regency')
            ->when($roleFilter, fn ($q) => $q->where('role', $roleFilter))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $regencies = Regency::active()->with('activeDistricts')->get();
        $districts = District::query()->with('regency')->active()->get()
            ->sortBy(fn (District $d) => ($d->regency?->name ?? '').' - '.$d->name)
            ->values();
        $roles = UserRole::cases();

        return view('admin.users.index', compact(
            'users', 'regencies', 'districts', 'roles', 'roleFilter', 'search'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::min(8)],
            'role' => ['required', Rule::in(UserRole::values())],
            'district_id' => [
                'nullable',
                'integer',
                'exists:districts,id',
                Rule::requiredIf(fn () => $request->input('role') === UserRole::PengawasLapangan->value),
            ],
        ], [
            'district_id.required' => 'Pengawas Lapangan wajib dipetakan ke salah satu Kecamatan di Provinsi Lampung.',
        ]);

        $role = UserRole::from($validated['role']);

        User::create([
            'name' => trim($validated['name']),
            'email' => mb_strtolower(trim($validated['email'])),
            'password' => $validated['password'],
            'role' => $role,
            'district_id' => $role === UserRole::PengawasLapangan ? (int) $validated['district_id'] : null,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        return back()->with('success', 'Akun pengguna berhasil dibuat.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'role' => ['required', Rule::in(UserRole::values())],
            'district_id' => [
                'nullable',
                'integer',
                'exists:districts,id',
                Rule::requiredIf(fn () => $request->input('role') === UserRole::PengawasLapangan->value),
            ],
            'is_active' => ['required', 'boolean'],
            'password' => ['nullable', Password::min(8)],
        ], [
            'district_id.required' => 'Pengawas Lapangan wajib dipetakan ke salah satu Kecamatan di Provinsi Lampung.',
        ]);

        if ($user->id === $request->user()->id && ! (bool) $validated['is_active']) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $wasActive = $user->is_active;
        $role = UserRole::from($validated['role']);

        $payload = [
            'name' => trim($validated['name']),
            'role' => $role,
            'district_id' => $role === UserRole::PengawasLapangan ? (int) $validated['district_id'] : null,
            'is_active' => (bool) $validated['is_active'],
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = $validated['password'];
        }

        $user->update($payload);

        if ($wasActive && ! $user->is_active && $user->isPengawas()) {
            $this->workflow->notifyDinasIfSupervisorDeactivatedWithActiveWork($user);
        }

        return back()->with('success', "Akun {$user->name} berhasil diperbarui.");
    }
}
