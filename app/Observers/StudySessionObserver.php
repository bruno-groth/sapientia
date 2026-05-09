<?php

namespace App\Observers;

use App\Models\StudySession;
use App\Models\UserConceptProgress;

class StudySessionObserver
{
    /**
     * Auto-create/update UserConceptProgress whenever a study session is recorded.
     * Each session adds 0.25 to mastery_score (4 sessions = completed).
     */
    public function created(StudySession $session): void
    {
        $progress = UserConceptProgress::firstOrCreate(
            [
                'user_id'    => $session->user_id,
                'concept_id' => $session->concept_id,
            ],
            [
                'tenant_id'        => $session->tenant_id,
                'status'           => 'not_started',
                'mastery_score'    => 0.00,
                'last_reviewed_at' => null,
            ]
        );

        $newScore  = min(1.00, round((float) $progress->mastery_score + 0.25, 2));
        $newStatus = $newScore >= 1.00 ? 'completed' : 'in_progress';

        $progress->update([
            'mastery_score'    => $newScore,
            'status'           => $newStatus,
            'last_reviewed_at' => $session->date,
        ]);
    }
}
