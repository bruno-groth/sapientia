<?php

namespace App\Http\Controllers;

use App\Models\Concept;
use App\Models\LearningPath;
use App\Models\Note;
use App\Models\StudySession;
use App\Models\UserConceptProgress;
use App\Services\ProgressService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class StudyController extends Controller
{
    public function __construct(
        private readonly ProgressService $progressService
    ) {}

    public function show(Concept $concept): Response
    {
        $this->authorize('view', $concept);

        $concept->load(['topic.subdomain.domain', 'books']);

        $user = auth()->user();

        $previousNotes = StudySession::where('user_id', $user->id)
            ->where('concept_id', $concept->id)
            ->whereNotNull('notes')
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->limit(5)
            ->get()
            ->map(fn($s) => [
                'id' => $s->id,
                'date' => $s->date->format('d/m/Y'),
                'notes' => $s->notes,
            ]);

        $status = UserConceptProgress::where('user_id', $user->id)
            ->where('concept_id', $concept->id)
            ->first()?->status ?? 'not_started';

        $concept->status = $status;

        // Pre-fill from existing session when editing same-day
        $existingSession = null;
        if ($sessionId = session('editSessionId')) {
            $existing = \App\Models\StudySession::find($sessionId);
            if ($existing && $existing->user_id === $user->id) {
                $existingSession = [
                    'id'               => $existing->id,
                    'book_id'          => $existing->book_id,
                    'duration_minutes' => $existing->duration_minutes,
                    'notes'            => $existing->notes,
                    'status'           => $status,
                ];
            }
        }

        return Inertia::render('Study/Show', [
            'concept'         => $concept,
            'books'           => $concept->books,
            'previousNotes'   => $previousNotes,
            'existingSession' => $existingSession,
        ]);
    }

    public function storeSession(Request $request, Concept $concept): RedirectResponse
    {
        $this->authorize('view', $concept);
        $this->authorize('create', StudySession::class);

        $validated = $request->validate([
            'book_id' => 'nullable|exists:books,id',
            'date' => 'required|date',
            'duration_minutes' => 'required|integer|min:1',
            'notes' => 'nullable|string',
            'status' => 'required|in:not_started,in_progress,completed',
        ]);

        $concept->loadMissing('topic.subdomain.domain');

        $flash = DB::transaction(function () use ($request, $concept, $validated) {
            $user = $request->user();

            // 1. Create Study Session
            StudySession::create([
                'tenant_id'        => $user->tenant_id,
                'user_id'          => $user->id,
                'concept_id'       => $concept->id,
                'book_id'          => $validated['book_id'] ?? null,
                'date'             => $validated['date'],
                'duration_minutes' => $validated['duration_minutes'],
                'notes'            => $validated['notes'] ?? null,
            ]);

            // 1b. Create Note if content exists
            if (!empty($validated['notes'] ?? null)) {
                Note::create([
                    'tenant_id'  => $user->tenant_id,
                    'user_id'    => $user->id,
                    'concept_id' => $concept->id,
                    'domain_id'  => $concept->topic->subdomain->domain_id,
                    'title'      => 'Nota de estudo: ' . $concept->name,
                    'content'    => $validated['notes'],
                ]);
            }

            // 2. Update Progress
            $progress = UserConceptProgress::firstOrNew([
                'user_id'    => $user->id,
                'concept_id' => $concept->id,
            ]);

            $progress->tenant_id = $user->tenant_id;
            $progress->status    = $validated['status'];

            if ($progress->status === 'completed') {
                $progress->mastery_score = 1.0;
            } else {
                $progress->mastery_score = min(1.0, (float) $progress->mastery_score + 0.25);
                if ($progress->mastery_score >= 1.0) {
                    $progress->status = 'completed';
                }
            }

            $progress->last_reviewed_at = now();
            $progress->save();

            $flash = [];

            if ($progress->status === 'completed') {
                // 10.1 — Next concept in active learning path
                $activePath = LearningPath::where('user_id', $user->id)
                    ->where('is_active', true)
                    ->with(['items' => fn ($q) => $q->orderBy('order'), 'items.concept.topic.subdomain.domain'])
                    ->first();

                if ($activePath) {
                    $items       = $activePath->items->values();
                    $currentIdx  = $items->search(fn ($item) => $item->concept_id === $concept->id);

                    if ($currentIdx !== false) {
                        $nextItem = $items->get($currentIdx + 1);
                        if ($nextItem) {
                            $next = $nextItem->concept;
                            $nextProgress = UserConceptProgress::where('user_id', $user->id)
                                ->where('concept_id', $next->id)
                                ->first();

                            if (($nextProgress->status ?? 'not_started') !== 'completed') {
                                $flash['nextConcept'] = [
                                    'id'     => $next->id,
                                    'name'   => $next->name,
                                    'topic'  => $next->topic->name,
                                    'domain' => $next->topic->subdomain->domain->name,
                                ];
                            }
                        }
                    }
                }

                // 10.2 — Topic milestone
                $topic         = $concept->topic;
                $topicConcepts = $topic->concepts()->where('is_skipped', false)->pluck('id');
                $doneInTopic   = UserConceptProgress::where('user_id', $user->id)
                    ->whereIn('concept_id', $topicConcepts)
                    ->where('status', 'completed')
                    ->count();

                if ($topicConcepts->count() > 0 && $doneInTopic === $topicConcepts->count()) {
                    $flash['topicCompleted'] = $topic->name;

                    // 10.3 — Domain milestone (only check if topic just completed)
                    $domain         = $concept->topic->subdomain->domain;
                    $domainConcepts = Concept::whereHas('topic.subdomain', fn ($q) => $q->where('domain_id', $domain->id))
                        ->where('is_skipped', false)
                        ->pluck('id');
                    $doneInDomain   = UserConceptProgress::where('user_id', $user->id)
                        ->whereIn('concept_id', $domainConcepts)
                        ->where('status', 'completed')
                        ->count();

                    if ($domainConcepts->count() > 0 && $doneInDomain === $domainConcepts->count()) {
                        $flash['domainCompleted'] = $domain->name;
                    }
                }
            }

            return $flash;
        });

        $date = $validated['date'];

        $redirect = redirect()->route('study-sessions.index', ['day' => $date])
            ->with('success', 'Sessão de estudo registrada.');

        if (!empty($flash)) {
            $redirect = $redirect->with($flash);
        }

        return $redirect;
    }
}
