<?php

namespace App\Http\Controllers;

use App\Models\Concept;
use App\Models\LearningPath;
use App\Models\LearningPathItem;
use App\Models\UserConceptProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LearningPathController extends Controller
{
    public function index(): Response
    {
        $user = auth()->user();

        $paths = LearningPath::where('user_id', $user->id)
            ->withCount('items')
            ->orderByDesc('is_active')
            ->orderByDesc('updated_at')
            ->get()
            ->map(fn($path) => [
                'id' => $path->id,
                'name' => $path->name,
                'description' => $path->description,
                'is_active' => $path->is_active,
                'items_count' => $path->items_count,
            ]);

        return Inertia::render('Planning/Index', [
            'paths' => $paths,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $user = $request->user();

        LearningPath::create([
            'tenant_id' => $user->tenant_id,
            'user_id' => $user->id,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_active' => false,
        ]);

        return back()->with('success', 'Trilha criada com sucesso.');
    }

    public function show(LearningPath $learningPath): Response
    {
        $this->authorize('view', $learningPath);

        $user = auth()->user();

        $learningPath->load([
            'items.concept.topic.subdomain.domain',
        ]);

        $conceptIds = $learningPath->items->pluck('concept_id')->toArray();
        $progressMap = UserConceptProgress::where('user_id', $user->id)
            ->whereIn('concept_id', $conceptIds)
            ->pluck('status', 'concept_id');

        $items = $learningPath->items->map(fn($item) => [
            'id' => $item->id,
            'order' => $item->order,
            'concept' => [
                'id' => $item->concept->id,
                'name' => $item->concept->name,
                'description' => $item->concept->description,
                'difficulty' => $item->concept->difficulty,
                'topic' => [
                    'name' => $item->concept->topic->name,
                    'subdomain' => [
                        'name' => $item->concept->topic->subdomain->name,
                        'domain' => [
                            'id' => $item->concept->topic->subdomain->domain->id,
                            'name' => $item->concept->topic->subdomain->domain->name,
                            'color' => $item->concept->topic->subdomain->domain->color,
                        ],
                    ],
                ],
            ],
            'status' => $progressMap[$item->concept_id] ?? 'not_started',
        ]);

        // All concepts the user has access to (for the add-concept picker)
        $allConcepts = Concept::whereHas('topic.subdomain.domain', fn($q) => $q->where('tenant_id', $user->tenant_id))
            ->with('topic.subdomain.domain')
            ->get()
            ->map(fn($c) => [
                'id' => $c->id,
                'name' => $c->name,
                'domain_name' => $c->topic->subdomain->domain->name,
                'domain_color' => $c->topic->subdomain->domain->color,
            ]);

        return Inertia::render('Planning/Show', [
            'path' => [
                'id' => $learningPath->id,
                'name' => $learningPath->name,
                'description' => $learningPath->description,
                'is_active' => $learningPath->is_active,
            ],
            'items' => $items,
            'allConcepts' => $allConcepts,
        ]);
    }

    public function update(Request $request, LearningPath $learningPath): RedirectResponse
    {
        $this->authorize('update', $learningPath);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $learningPath->update($validated);

        return back()->with('success', 'Trilha atualizada.');
    }

    public function destroy(LearningPath $learningPath): RedirectResponse
    {
        $this->authorize('delete', $learningPath);

        $learningPath->delete();

        return redirect()->route('learning-paths.index')->with('success', 'Trilha removida.');
    }

    public function activate(LearningPath $learningPath): RedirectResponse
    {
        $this->authorize('update', $learningPath);

        // Deactivate all other paths for this user
        LearningPath::where('user_id', auth()->id())->update(['is_active' => false]);

        $learningPath->update(['is_active' => true]);

        return back()->with('success', 'Trilha ativada! A fila de estudo no Dashboard foi atualizada.');
    }

    public function deactivate(LearningPath $learningPath): RedirectResponse
    {
        $this->authorize('update', $learningPath);

        $learningPath->update(['is_active' => false]);

        return back()->with('success', 'Trilha desativada.');
    }

    public function addConcept(Request $request, LearningPath $learningPath): RedirectResponse
    {
        $this->authorize('update', $learningPath);

        $validated = $request->validate([
            'concept_id' => 'required|exists:concepts,id',
        ]);

        $maxOrder = $learningPath->items()->max('order') ?? 0;

        LearningPathItem::firstOrCreate(
            ['learning_path_id' => $learningPath->id, 'concept_id' => $validated['concept_id']],
            ['order' => $maxOrder + 1]
        );

        return back()->with('success', 'Conceito adicionado à trilha.');
    }

    public function removeConcept(LearningPath $learningPath, LearningPathItem $item): RedirectResponse
    {
        $this->authorize('update', $learningPath);

        $item->delete();

        return back()->with('success', 'Conceito removido da trilha.');
    }

    public function reorder(Request $request, LearningPath $learningPath): RedirectResponse
    {
        $this->authorize('update', $learningPath);

        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:learning_path_items,id',
            'items.*.order' => 'required|integer|min:0',
        ]);

        foreach ($validated['items'] as $itemData) {
            LearningPathItem::where('id', $itemData['id'])
                ->where('learning_path_id', $learningPath->id)
                ->update(['order' => $itemData['order']]);
        }

        return back()->with('success', 'Ordem atualizada.');
    }
}
