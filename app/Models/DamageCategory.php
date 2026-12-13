<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DamageCategory extends Model
{
    protected $fillable = [
        'infrastructure_category_id',
        'name',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function infrastructureCategory(): BelongsTo
    {
        return $this->belongsTo(InfrastructureCategory::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->whereHas('infrastructureCategory', fn ($q) => $q->where('is_active', true))
            ->orderBy('name');
    }
}
