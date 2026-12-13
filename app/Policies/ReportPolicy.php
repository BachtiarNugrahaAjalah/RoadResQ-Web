<?php

namespace App\Policies;

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\User;

class ReportPolicy
{
    public function viewPublic(?User $user, Report $report): bool
    {
        return $report->isPubliclyVisible();
    }

    public function viewAsReporter(User $user, Report $report): bool
    {
        return $user->isMasyarakat() && $report->reporter_id === $user->id;
    }

    public function cancel(User $user, Report $report): bool
    {
        return $user->isMasyarakat()
            && $report->reporter_id === $user->id
            && ! $report->isArchived()
            && $report->status === ReportStatus::MenungguVerifikasi;
    }

    public function viewAsDinas(User $user, Report $report): bool
    {
        return $user->isDinas();
    }

    public function manageDinasActions(User $user, Report $report): bool
    {
        return $user->isDinas() && ! $report->isArchived() && ! $report->isFinal();
    }

    public function viewAsSupervisor(User $user, Report $report): bool
    {
        return $user->isPengawas()
            && ! $report->isArchived()
            && $report->isAssignedTo($user);
    }

    public function handleAsSupervisor(User $user, Report $report): bool
    {
        return $this->viewAsSupervisor($user, $report) && ! $report->isFinal();
    }

    public function archiveOrRestore(User $user, Report $report): bool
    {
        return $user->isSuperAdmin() && $report->isFinal();
    }
}
