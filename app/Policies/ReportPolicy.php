<?php

namespace App\Policies;

use App\Models\Report;
use App\Models\User;

class ReportPolicy
{
    /**
     * Determine whether the user can view the report.
     */
    public function view(User $user, Report $report): bool
    {
        return $user->id === $report->user_id || $user->role === 'admin';
    }

    /**
     * Determine whether the user can download the report's private evidence.
     */
    public function downloadEvidence(User $user, Report $report): bool
    {
        return $user->id === $report->user_id || $user->role === 'admin';
    }
}