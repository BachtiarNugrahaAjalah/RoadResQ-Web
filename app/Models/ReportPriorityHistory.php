<?php

namespace App\Models;

use App\Enums\ReportUrgency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportPriorityHistory extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'report_id',
        'actor_id',
        'old_urgency',
        'new_urgency',
        'reason',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function oldUrgencyLabel(): string
    {
        return $this->old_urgency
            ? (ReportUrgency::tryFrom($this->old_urgency)?->label() ?? $this->old_urgency)
            : 'Belum Ditentukan';
    }

    public function newUrgencyLabel(): string
    {
        return ReportUrgency::tryFrom($this->new_urgency)?->label() ?? $this->new_urgency;
    }
}
