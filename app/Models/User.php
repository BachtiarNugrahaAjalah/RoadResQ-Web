<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'district_id',
        'is_active',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_active' => 'boolean',
        ];
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(ReportAssignment::class, 'field_supervisor_id');
    }

    public function activeAssignments(): HasMany
    {
        return $this->hasMany(ReportAssignment::class, 'field_supervisor_id')
            ->whereNull('ended_at');
    }

    public function appNotifications(): HasMany
    {
        return $this->hasMany(AppNotification::class, 'user_id');
    }

    public function unreadAppNotificationsCount(): int
    {
        return $this->appNotifications()->whereNull('read_at')->count();
    }

    public function hasRole(UserRole|string ...$roles): bool
    {
        foreach ($roles as $role) {
            $value = $role instanceof UserRole ? $role->value : $role;
            if ($this->role?->value === $value) {
                return true;
            }
        }

        return false;
    }

    public function isMasyarakat(): bool
    {
        return $this->role === UserRole::Masyarakat;
    }

    public function isPengawas(): bool
    {
        return $this->role === UserRole::PengawasLapangan;
    }

    public function isDinas(): bool
    {
        return $this->role === UserRole::PegawaiDinas;
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === UserRole::SuperAdmin;
    }

    public function dashboardRoute(): string
    {
        return $this->role?->dashboardRoute() ?? 'home';
    }

    public function scopeActiveSupervisors($query)
    {
        return $query->where('role', UserRole::PengawasLapangan->value)
            ->where('is_active', true);
    }

    public function scopeActiveDinas($query)
    {
        return $query->where('role', UserRole::PegawaiDinas->value)
            ->where('is_active', true);
    }
}
