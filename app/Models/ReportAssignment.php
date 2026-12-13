<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportAssignment extends Model
{
    protected $fillable = [
        'report_id',
        'field_supervisor_id',
        'recommended_supervisor_id',
        'is_override_district',
        'assigned_by_dinas_id',
        'assigned_at',
        'ended_at',
        'ended_by',
        'end_reason',
        'assignment_note',
    ];

    protected function casts(): array
    {
        return [
            'is_override_district' => 'boolean',
            'assigned_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function fieldSupervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'field_supervisor_id');
    }

    public function recommendedSupervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recommended_supervisor_id');
    }

    public function assignedByDinas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by_dinas_id');
    }

    public function endedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ended_by');
    }

    public function isActive(): bool
    {
        return $this->ended_at === null;
    }
}
