<?php

namespace App\Models;

use App\Enums\ReportStatus;
use App\Enums\ReportUrgency;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Report extends Model
{
    protected $fillable = [
        'report_code',
        'reporter_id',
        'regency_id',
        'district_id',
        'district_detection_source',
        'infrastructure_category_id',
        'damage_category_id',
        'title',
        'description',
        'urgency',
        'status',
        'address',
        'latitude',
        'longitude',
        'archived_at',
        'archived_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => ReportStatus::class,
            'urgency' => ReportUrgency::class,
            'latitude' => 'float',
            'longitude' => 'float',
            'archived_at' => 'datetime',
        ];
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function regency(): BelongsTo
    {
        return $this->belongsTo(Regency::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function infrastructureCategory(): BelongsTo
    {
        return $this->belongsTo(InfrastructureCategory::class);
    }

    public function damageCategory(): BelongsTo
    {
        return $this->belongsTo(DamageCategory::class);
    }

    public function archivedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'archived_by');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ReportImage::class)->orderBy('uploaded_at');
    }

    public function initialImages(): HasMany
    {
        return $this->hasMany(ReportImage::class)
            ->where('image_type', 'initial')
            ->orderBy('uploaded_at');
    }

    public function completionImages(): HasMany
    {
        return $this->hasMany(ReportImage::class)
            ->where('image_type', 'completion')
            ->orderBy('uploaded_at');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(ReportAssignment::class)->orderByDesc('assigned_at');
    }

    public function activeAssignment(): HasOne
    {
        return $this->hasOne(ReportAssignment::class)->whereNull('ended_at');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(ReportStatusHistory::class)->orderByDesc('created_at')->orderByDesc('id');
    }

    public function priorityHistories(): HasMany
    {
        return $this->hasMany(ReportPriorityHistory::class)->orderByDesc('created_at')->orderByDesc('id');
    }

    public function archiveHistories(): HasMany
    {
        return $this->hasMany(ReportArchiveHistory::class)->orderByDesc('created_at')->orderByDesc('id');
    }

    public function isArchived(): bool
    {
        return $this->archived_at !== null;
    }

    public function isPubliclyVisible(): bool
    {
        return ! $this->isArchived() && $this->status?->isPublic();
    }

    public function isFinal(): bool
    {
        return (bool) $this->status?->isFinal();
    }

    public function isAssignedTo(User $user): bool
    {
        return $this->activeAssignment()
            ->where('field_supervisor_id', $user->id)
            ->exists();
    }

    public function urgencyLabel(): string
    {
        return $this->urgency?->label() ?? 'Belum Ditentukan';
    }

    public function urgencyBadgeClasses(): string
    {
        return $this->urgency?->badgeClasses() ?? 'bg-slate-100 text-slate-500 border-slate-200';
    }

    public function scopeNotArchived(Builder $query): Builder
    {
        return $query->whereNull('archived_at');
    }

    public function scopeOnlyArchived(Builder $query): Builder
    {
        return $query->whereNotNull('archived_at');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->whereNull('archived_at')
            ->whereIn('status', ReportStatus::publicValues());
    }

    public function scopeFinalStatuses(Builder $query): Builder
    {
        return $query->whereIn('status', ReportStatus::finalValues());
    }

    public function scopeAssignedTo(Builder $query, int $supervisorId): Builder
    {
        return $query->whereHas('activeAssignment', function (Builder $q) use ($supervisorId) {
            $q->where('field_supervisor_id', $supervisorId);
        });
    }

    /**
     * Apply shared search & filter criteria consistently across UI and exports.
     */
    public function scopeApplyFilters(Builder $query, array $filters): Builder
    {
        if (! empty($filters['q'])) {
            $search = trim((string) $filters['q']);
            $query->where(function (Builder $q) use ($search) {
                $q->where('report_code', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['regency_id'])) {
            $query->where('regency_id', (int) $filters['regency_id']);
        }

        if (! empty($filters['district_id'])) {
            $query->where('district_id', (int) $filters['district_id']);
        }

        if (! empty($filters['infrastructure_category_id'])) {
            $query->where('infrastructure_category_id', (int) $filters['infrastructure_category_id']);
        }

        if (! empty($filters['damage_category_id'])) {
            $query->where('damage_category_id', (int) $filters['damage_category_id']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', (string) $filters['status']);
        }

        if (! empty($filters['urgency'])) {
            if ($filters['urgency'] === 'unset') {
                $query->whereNull('urgency');
            } else {
                $query->where('urgency', (string) $filters['urgency']);
            }
        }

        if (! empty($filters['assignment_state'])) {
            if ($filters['assignment_state'] === 'unassigned') {
                $query->whereDoesntHave('activeAssignment');
            } elseif ($filters['assignment_state'] === 'assigned') {
                $query->whereHas('activeAssignment');
            }
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query;
    }

    /**
     * Strict public projection (no PII, no internal_note, no internal assignment info).
     */
    public function toPublicArray(): array
    {
        return [
            'report_code' => $this->report_code,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status?->value,
            'status_label' => $this->status?->label(),
            'urgency' => $this->urgency?->value,
            'urgency_label' => $this->urgencyLabel(),
            'regency' => $this->regency?->name,
            'district' => $this->district?->name,
            'infrastructure_category' => $this->infrastructureCategory?->name,
            'damage_category' => $this->damageCategory?->name,
            'address' => $this->address,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'created_at' => $this->created_at?->toIso8601String(),
            'initial_images' => $this->initialImages->map(fn (ReportImage $img) => [
                'url' => $img->url(),
                'uploaded_at' => $img->uploaded_at?->toIso8601String(),
            ])->values()->all(),
            'completion_images' => $this->completionImages->map(fn (ReportImage $img) => [
                'url' => $img->url(),
                'uploaded_at' => $img->uploaded_at?->toIso8601String(),
            ])->values()->all(),
            'status_histories' => $this->statusHistories->map(fn (ReportStatusHistory $h) => [
                'old_status' => $h->old_status,
                'new_status' => $h->new_status,
                'public_note' => $h->public_note,
                'created_at' => $h->created_at?->toIso8601String(),
            ])->values()->all(),
        ];
    }

    /**
     * Strict Super Admin archive index projection (non-PII metadata only).
     */
    public function toArchiveIndexArray(): array
    {
        return [
            'id' => $this->id,
            'report_code' => $this->report_code,
            'title' => $this->title,
            'regency' => $this->regency?->name,
            'district' => $this->district?->name,
            'infrastructure_category' => $this->infrastructureCategory?->name,
            'damage_category' => $this->damageCategory?->name,
            'status' => $this->status?->value,
            'status_label' => $this->status?->label(),
            'created_at' => $this->created_at?->toIso8601String(),
            'archived_at' => $this->archived_at?->toIso8601String(),
        ];
    }
}
