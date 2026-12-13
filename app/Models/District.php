<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class District extends Model
{
    protected $fillable = [
        'regency_id',
        'code',
        'name',
        'boundary_geo',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'boundary_geo' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function regency(): BelongsTo
    {
        return $this->belongsTo(Regency::class);
    }

    public function supervisors(): HasMany
    {
        return $this->hasMany(User::class, 'district_id')
            ->where('role', UserRole::PengawasLapangan->value);
    }

    public function activeSupervisors(): HasMany
    {
        return $this->supervisors()->where('is_active', true);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->whereHas('regency', fn ($q) => $q->where('is_active', true))
            ->orderBy('name');
    }
}
