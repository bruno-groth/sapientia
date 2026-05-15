<?php

namespace App\Services;

use App\Models\StudySession;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class StreakService
{
    public function currentStreak(User $user): int
    {
        $dates = $this->getStudyDates($user);

        if ($dates->isEmpty()) {
            return 0;
        }

        $streak = 0;
        $today  = Carbon::today();
        $cursor = $dates->first();

        // Accept today OR yesterday as start of active streak
        if (! $cursor->isSameDay($today) && ! $cursor->isSameDay($today->copy()->subDay())) {
            return 0;
        }

        foreach ($dates as $date) {
            if ($cursor->diffInDays($date) <= 1) {
                $streak++;
                $cursor = $date;
            } else {
                break;
            }
        }

        return $streak;
    }

    public function bestStreak(User $user): int
    {
        $dates = $this->getStudyDates($user);

        if ($dates->isEmpty()) {
            return 0;
        }

        $best    = 1;
        $current = 1;
        $prev    = $dates->first();

        foreach ($dates->skip(1) as $date) {
            if ($prev->diffInDays($date) === 1) {
                $current++;
            } else {
                $current = 1;
            }
            $best = max($best, $current);
            $prev = $date;
        }

        return $best;
    }

    /** Unique study dates in the current week */
    public function activeDaysInWeek(User $user): Collection
    {
        $start = Carbon::today()->startOfWeek();
        $end   = Carbon::today()->endOfWeek();

        return StudySession::where('user_id', $user->id)
            ->whereBetween('date', [$start, $end])
            ->selectRaw('DATE(date) as day')
            ->groupBy('day')
            ->pluck('day');
    }

    /** Unique study dates descending */
    private function getStudyDates(User $user): Collection
    {
        return StudySession::where('user_id', $user->id)
            ->selectRaw('DATE(date) as day')
            ->groupBy('day')
            ->orderByDesc('day')
            ->pluck('day')
            ->map(fn (string $d) => Carbon::parse($d));
    }
}
