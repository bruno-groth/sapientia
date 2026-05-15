<?php

namespace App\Http\Controllers;

use App\Models\Domain;
use App\Models\Note;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class NoteController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Note::class);

        $notes = Note::with(['domain', 'concept'])
            ->where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->paginate(20);

        $domains = Domain::where('is_active', true)
            ->where('tenant_id', $request->user()->tenant_id)
            ->orderBy('name')
            ->get(['id', 'name', 'color']);

        return Inertia::render('Notes/Index', [
            'notes' => $notes,
            'domains' => $domains,
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Note::class);

        return Inertia::render('Notes/Create', [
            'domains' => Domain::where('is_active', true)->get(['id', 'name', 'color']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Note::class);

        $validated = $request->validate([
            'domain_id' => 'nullable|exists:domains,id',
            'title' => 'nullable|string|max:255',
            'content' => 'required|string',
            'tags' => 'nullable|array',
        ]);

        Note::create(array_merge($validated, [
            'tenant_id' => $request->user()->tenant_id,
            'user_id' => $request->user()->id,
        ]));

        return redirect()->route('notes.index')
            ->with('success', 'Nota criada com sucesso.');
    }

    public function show(Note $note): Response
    {
        $this->authorize('view', $note);

        $note->load(['domain', 'concept']);

        return Inertia::render('Notes/Show', [
            'note' => $note,
        ]);
    }

    public function edit(Note $note): Response
    {
        $this->authorize('update', $note);

        $note->load(['domain', 'concept']);

        return Inertia::render('Notes/Edit', [
            'note' => $note,
            'domains' => Domain::where('is_active', true)->get(['id', 'name', 'color']),
        ]);
    }

    public function update(Request $request, Note $note): RedirectResponse
    {
        $this->authorize('update', $note);

        $validated = $request->validate([
            'domain_id' => 'nullable|exists:domains,id',
            'title' => 'nullable|string|max:255',
            'content' => 'required|string',
            'tags' => 'nullable|array',
        ]);

        $note->update($validated);

        return redirect()->route('notes.show', $note)
            ->with('success', 'Nota atualizada.');
    }

    public function destroy(Note $note): RedirectResponse
    {
        $this->authorize('delete', $note);

        $note->delete();

        return redirect()->route('notes.index')
            ->with('success', 'Nota removida.');
    }
}
