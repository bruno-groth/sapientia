<?php

namespace App\Services;

use App\Models\Domain;
use App\Models\LearningPath;
use App\Models\StudySession;
use App\Models\User;
use App\Models\UserConceptProgress;
use Illuminate\Support\Collection;

class ProgressService
{
    /**
     * Lightweight progress per domain — used by the Dashboard.
     *
     * @return Collection<int, array{id: int, name: string, color: string|null, icon: string|null,
     *     progress: float, concept_count: int, completed: int, in_progress: int,
     *     last_studied_at: string|null, last_studied_at_human: string|null}>
     */
    public function domainProgress(User $user): Collection
    {
        return $this->buildProgress($user, withSubdomains: false);
    }

    /**
     * Get the study queue for a user, optionally filtered by domain.
     * When the user has an active LearningPath (and no domain filter), that path's order is used.
     *
     * @return Collection<int, array>
     */
    public function studyQueue(User $user, ?int $domainId = null, int $limit = 5): Collection
    {
        // Active learning path takes priority when no domain filter is applied
        if (! $domainId) {
            $activePath = LearningPath::where('user_id', $user->id)
                ->where('is_active', true)
                ->first();

            if ($activePath) {
                return $this->studyQueueFromPath($user, $activePath, $limit);
            }
        }

        // Fallback: domain-based queue (in_progress first, then not_started)
        $query = Domain::where('is_active', true)
            ->with([
                'subdomains.topics' => fn ($q) => $q->where('is_skipped', false)->orderBy('order'),
                'subdomains.topics.concepts' => fn ($q) => $q->where('is_skipped', false)->orderBy('order'),
            ]);

        if ($domainId) {
            $query->where('id', $domainId);
        }

        $domains = $query->get();

        $allConcepts = $domains->flatMap(
            fn ($d) => $d->subdomains->flatMap(
                fn ($s) => $s->topics->flatMap(fn ($t) => $t->concepts)
            )
        );

        $conceptIds = $allConcepts->pluck('id');

        $progressMap = UserConceptProgress::where('user_id', $user->id)
            ->whereIn('concept_id', $conceptIds)
            ->get()
            ->keyBy('concept_id');

        return $allConcepts
            ->map(function ($concept) use ($progressMap) {
                $progress = $progressMap->get($concept->id);
                $concept->status = $progress?->status ?? 'not_started';
                $concept->last_studied_at = $progress?->last_reviewed_at;
                $concept->last_studied_at_human = $progress?->last_reviewed_at?->diffForHumans();
                return $concept;
            })
            ->filter(fn ($c) => $c->status !== 'completed')
            ->sort(function ($a, $b) {
                if ($a->status === 'in_progress' && $b->status !== 'in_progress') return -1;
                if ($a->status !== 'in_progress' && $b->status === 'in_progress') return 1;
                return 0;
            })
            ->take($limit)
            ->values();
    }

    /**
     * Build study queue from an active LearningPath, respecting path item order.
     */
    private function studyQueueFromPath(User $user, LearningPath $activePath, int $limit): Collection
    {
        $activePath->load(['items.concept.topic.subdomain.domain']);

        $conceptIds = $activePath->items->pluck('concept_id');

        $progressMap = UserConceptProgress::where('user_id', $user->id)
            ->whereIn('concept_id', $conceptIds)
            ->get()
            ->keyBy('concept_id');

        return $activePath->items
            ->map(function ($item) use ($progressMap) {
                $concept = $item->concept;
                $progress = $progressMap->get($concept->id);
                $concept->status = $progress?->status ?? 'not_started';
                $concept->last_studied_at = $progress?->last_reviewed_at;
                $concept->last_studied_at_human = $progress?->last_reviewed_at?->diffForHumans();
                return $concept;
            })
            ->filter(fn ($c) => $c->status !== 'completed')
            ->take($limit)
            ->values();
    }

    /**
     * Detailed progress with subdomain/topic/concept breakdown — used by Progress/Index.
     */
    public function detailedProgress(User $user): Collection
    {
        return $this->buildProgress($user, withSubdomains: true);
    }

    /**
     * Overall weighted progress across all active domains (0.0 – 1.0).
     */
    public function overallProgress(User $user): float
    {
        $domains = $this->domainProgress($user);
        $total   = $domains->sum('concept_count');

        if ($total === 0) {
            return 0.0;
        }

        $weighted = $domains->sum(fn (array $d) => $d['progress'] * $d['concept_count']);

        return round($weighted / $total, 4);
    }

    /**
     * Summary stats used by DashboardController.
     *
     * @return array{completed: int, in_progress: int, study_time_hours: float}
     */
    public function stats(User $user): array
    {
        $rows    = UserConceptProgress::where('user_id', $user->id)->get();
        $minutes = (int) StudySession::where('user_id', $user->id)->sum('duration_minutes');

        return [
            'completed'        => $rows->where('status', 'completed')->count(),
            'in_progress'      => $rows->where('status', 'in_progress')->count(),
            'study_time_hours' => round($minutes / 60, 1),
        ];
    }

    // ─── Private ─────────────────────────────────────────────────────────────

    private function buildProgress(User $user, bool $withSubdomains): Collection
    {
        $domains = Domain::where('is_active', true)
            ->with([
                'subdomains'                 => fn ($q) => $q->orderBy('order'),
                'subdomains.topics'          => fn ($q) => $q->where('is_skipped', false)->orderBy('order'),
                'subdomains.topics.concepts' => fn ($q) => $q->where('is_skipped', false)->orderBy('order'),
            ])
            ->get();

        $allConceptIds = $domains->flatMap(
            fn ($d) => $d->subdomains->flatMap(
                fn ($s) => $s->topics->flatMap(
                    fn ($t) => $t->concepts->pluck('id')
                )
            )
        );

        $progressMap = UserConceptProgress::where('user_id', $user->id)
            ->whereIn('concept_id', $allConceptIds)
            ->get()
            ->keyBy('concept_id');

        return $domains->map(function (Domain $domain) use ($progressMap, $withSubdomains) {
            $concepts = $domain->subdomains->flatMap(
                fn ($s) => $s->topics->flatMap(fn ($t) => $t->concepts)
            );

            $lastStudied = $progressMap
                ->whereIn('concept_id', $concepts->pluck('id'))
                ->whereNotNull('last_reviewed_at')
                ->sortByDesc('last_reviewed_at')
                ->first();

            $data = [
                'id'            => $domain->id,
                'name'          => $domain->name,
                'color'         => $domain->color,
                'icon'          => $domain->icon,
                'priority'      => $domain->priority,
                'progress'      => $this->calcProgress($concepts, $progressMap),
                'concept_count' => $concepts->count(),
                'completed'     => $this->countByStatus($concepts, $progressMap, 'completed'),
                'in_progress'   => $this->countByStatus($concepts, $progressMap, 'in_progress'),
                'last_studied_at' => $lastStudied?->last_reviewed_at,
                'last_studied_at_human' => $lastStudied?->last_reviewed_at?->diffForHumans(),
            ];

            if ($withSubdomains) {
                $data['subdomains'] = $domain->subdomains->map(
                    fn ($sub) => $this->buildSubdomainData($sub, $progressMap)
                )->values();
            }

            return $data;
        });
    }

    /** @param \App\Models\Subdomain $sub */
    private function buildSubdomainData(mixed $sub, Collection $progressMap): array
    {
        $subConcepts = $sub->topics->flatMap(fn ($t) => $t->concepts);

        return [
            'id'            => $sub->id,
            'name'          => $sub->name,
            'progress'      => $this->calcProgress($subConcepts, $progressMap),
            'concept_count' => $subConcepts->count(),
            'completed'     => $this->countByStatus($subConcepts, $progressMap, 'completed'),
            'topics'        => $sub->topics->map(fn ($topic) => [
                'id'            => $topic->id,
                'name'          => $topic->name,
                'is_skipped'    => $topic->is_skipped,
                'concept_count' => $topic->concepts->count(),
                'completed'     => $this->countByStatus($topic->concepts, $progressMap, 'completed'),
                'concepts'      => $topic->concepts->map(fn ($c) => [
                    'id'            => $c->id,
                    'name'          => $c->name,
                    'difficulty'    => $c->difficulty,
                    'is_skipped'    => $c->is_skipped,
                    'status'        => $progressMap->get($c->id)?->status ?? 'not_started',
                    'mastery_score' => (float) ($progressMap->get($c->id)?->mastery_score ?? 0),
                ])->values(),
            ])->values(),
        ];
    }

    private function calcProgress(Collection $concepts, Collection $progressMap): float
    {
        if ($concepts->isEmpty()) {
            return 0.0;
        }

        $weightSum     = $concepts->sum(fn ($c) => (float) $c->weight);
        $weightedScore = $concepts->sum(
            fn ($c) => (float) $c->weight * (float) ($progressMap->get($c->id)?->mastery_score ?? 0)
        );

        return $weightSum > 0 ? round($weightedScore / $weightSum, 4) : 0.0;
    }

    private function countByStatus(Collection $concepts, Collection $progressMap, string $status): int
    {
        $ids = $concepts->pluck('id');

        return $progressMap
            ->filter(fn ($p) => $ids->contains($p->concept_id) && $p->status === $status)
            ->count();
    }
}
