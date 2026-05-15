<?php

namespace App\Http\Controllers;

use App\Models\Concept;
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

        return Inertia::render('Study/Show', [
            'concept' => $concept,
            'books' => $concept->books,
            'previousNotes' => $previousNotes,
        ]);
    }

    public function storeSession(Request $request, Concept $concept): RedirectResponse
    {
        $this->authorize('view', $concept);

        $validated = $request->validate([
            'book_id' => 'nullable|exists:books,id',
            'date' => 'required|date',
            'duration_minutes' => 'required|integer|min:1',
            'notes' => 'nullable|string',
            'status' => 'required|in:not_started,in_progress,completed',
        ]);

        DB::transaction(function () use ($request, $concept, $validated) {
            $user = $request->user();

            // 1. Create Study Session
            $session = StudySession::create([
                'tenant_id' => $user->tenant_id,
                'user_id' => $user->id,
                'concept_id' => $concept->id,
                'book_id' => $validated['book_id'],
                'date' => $validated['date'],
                'duration_minutes' => $validated['duration_minutes'],
                'notes' => $validated['notes'],
            ]);

            // 1b. Create Note if content exists
            if (!empty($validated['notes'])) {
                Note::create([
                    'tenant_id' => $user->tenant_id,
                    'user_id' => $user->id,
                    'concept_id' => $concept->id,
                    'domain_id' => $concept->topic->subdomain->domain_id,
                    'title' => 'Nota de estudo: ' . $concept->name,
                    'content' => $validated['notes'],
                ]);
            }

            // 2. Update Progress

            $progress = UserConceptProgress::firstOrNew([
                'user_id' => $user->id,
                'concept_id' => $concept->id,
            ]);

            $progress->tenant_id = $user->tenant_id;
            $progress->status = $validated['status'];
            
            // Increment mastery_score logic: 4 sessions = completed (1.0)
            if ($progress->status === 'completed') {
                $progress->mastery_score = 1.0;
            } else {
                $progress->mastery_score = min(1.0, (float)$progress->mastery_score + 0.25);
                if ($progress->mastery_score >= 1.0) {
                    $progress->status = 'completed';
                }
            }
            
            $progress->last_reviewed_at = now();
            $progress->save();
        });

        if ($request->boolean('andNext')) {
            $next = $this->progressService->studyQueue($request->user())->first();
            if ($next) {
                return redirect()->route('concepts.study', $next->id)
                    ->with('success', 'Estudo registrado! Próximo conceito carregado.');
            }
        }

        return redirect()->route('domains.show', $concept->topic->subdomain->domain_id)
            ->with('success', 'Sessão de estudo registrada.');
    }
}
