<?php

namespace App\Http\Controllers;

use App\Models\Note;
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

        $domains = \App\Models\Domain::where('is_active', true)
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
            'domains' => \App\Models\Domain::where('is_active', true)->get(),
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

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
