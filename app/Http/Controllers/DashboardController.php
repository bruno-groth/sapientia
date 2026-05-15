<?php

namespace App\Http\Controllers;

use App\Models\LearningPath;
use App\Models\StudySession;
use App\Services\ProgressService;
use App\Services\StreakService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __construct(
        private readonly ProgressService $progressService,
        private readonly StreakService $streakService,
    ) {
    }

    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        $stats          = $this->progressService->stats($user);
        $recentSessions = StudySession::with(['concept', 'book', 'concept.topic.subdomain.domain'])
            ->where('user_id', $user->id)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $hasActivePath = LearningPath::where('user_id', $user->id)
            ->where('is_active', true)
            ->exists();

        return Inertia::render('Dashboard', [
            'hasActivePath'     => $hasActivePath,
            'studyQueue'        => $this->progressService->studyQueue($user),
            'domainProgress'    => $this->progressService->domainProgress($user),
            'overallProgress'   => $this->progressService->overallProgress($user),
            'currentStreak'     => $this->streakService->currentStreak($user),
            'bestStreak'        => $this->streakService->bestStreak($user),
            'activeDays'        => $this->streakService->activeDaysInWeek($user),
            'studyTimeHours'    => $stats['study_time_hours'],
            'completedConcepts' => $stats['completed'],
            'recentSessions'    => $recentSessions,
        ]);
    }
}

