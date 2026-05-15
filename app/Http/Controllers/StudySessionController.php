<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudySessionRequest;
use App\Http\Requests\UpdateStudySessionRequest;
use App\Models\Book;
use App\Models\Concept;
use App\Models\StudySession;
use App\Services\StreakService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StudySessionController extends Controller
{
    public function __construct(private readonly StreakService $streakService)
    {
    }

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', StudySession::class);

        $month     = $request->get('month', now()->format('Y-m'));
        $centralDate = Carbon::parse($month . '-01');
        
        // Load sessions for 3 months (previous, current, next)
        $startDate = $centralDate->copy()->subMonth()->startOfMonth();
        $endDate   = $centralDate->copy()->addMonth()->endOfMonth();

        $sessions = StudySession::with(['concept.topic.subdomain.domain', 'book'])
            ->where('user_id', $request->user()->id)
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date')
            ->get()
            ->groupBy(fn ($s) => $s->date->toDateString());

        $user = $request->user();

        return Inertia::render('StudySessions/Index', [
            'month'         => $month,
            'sessionsByDay' => $sessions,
            'currentStreak' => $this->streakService->currentStreak($user),
            'bestStreak'    => $this->streakService->bestStreak($user),
            'activeDays'    => $this->streakService->activeDaysInWeek($user),
        ]);
    }

    public function create(Request $request): Response
    {
        $this->authorize('create', StudySession::class);

        return Inertia::render('StudySessions/Create', [
            'concepts' => Concept::select('id', 'name', 'topic_id')
                ->with('topic:id,name,subdomain_id', 'topic.subdomain:id,name,domain_id', 'topic.subdomain.domain:id,name')
                ->orderBy('name')
                ->get(),
            'books'       => Book::select('id', 'title', 'author')->orderBy('title')->get(),
            'defaultDate' => $request->get('date', today()->toDateString()),
        ]);
    }

    public function store(StoreStudySessionRequest $request): RedirectResponse
    {
        StudySession::create(array_merge(
            $request->validated(),
            [
                'tenant_id' => $request->user()->tenant_id,
                'user_id'   => $request->user()->id,
            ]
        ));

        return redirect()->route('study-sessions.index')
            ->with('success', 'Sessão de estudo registada.');
    }

    public function edit(StudySession $studySession): Response|RedirectResponse
    {
        $this->authorize('update', $studySession);

        // Same-day session → reopen Study Mode with prefilled data
        if ($studySession->date->isToday()) {
            return redirect()->route('concepts.study', $studySession->concept_id)
                ->with('editSessionId', $studySession->id);
        }

        return Inertia::render('StudySessions/Edit', [
            'session'  => $studySession,
            'concepts' => Concept::select('id', 'name', 'topic_id')
                ->with('topic:id,name,subdomain_id', 'topic.subdomain:id,name,domain_id', 'topic.subdomain.domain:id,name')
                ->orderBy('name')
                ->get(),
            'books' => Book::select('id', 'title', 'author')->orderBy('title')->get(),
        ]);
    }

    public function update(UpdateStudySessionRequest $request, StudySession $studySession): RedirectResponse
    {
        $studySession->update($request->validated());

        return redirect()->route('study-sessions.index')
            ->with('success', 'Sessão atualizada.');
    }

    public function destroy(StudySession $studySession): RedirectResponse
    {
        $this->authorize('delete', $studySession);

        $studySession->delete();

        return redirect()->route('study-sessions.index')
            ->with('success', 'Sessão removida.');
    }
}
