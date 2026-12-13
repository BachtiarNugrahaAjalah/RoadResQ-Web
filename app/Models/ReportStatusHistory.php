<?php

namespace App\Models;

use App\Enums\ReportStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportStatusHistory extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'report_id',
        'actor_id',
        'old_status',
        'new_status',
        'public_note',
        'internal_note',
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

    public function oldStatusLabel(): ?string
    {
        return $this->old_status ? ReportStatus::tryFrom($this->old_status)?->label() : null;
    }

    public function newStatusLabel(): string
    {
        return ReportStatus::tryFrom($this->new_status)?->label() ?? $this->new_status;
    }
}
