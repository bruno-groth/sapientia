<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConceptRequest;
use App\Http\Requests\UpdateConceptRequest;
use App\Models\Concept;
use Illuminate\Http\RedirectResponse;

class ConceptController extends Controller
{
    public function store(StoreConceptRequest $request): RedirectResponse
    {
        $concept = Concept::create($request->validated());

        return redirect()->route('domains.show', $concept->topic->subdomain->domain_id)
            ->with('success', 'Conceito criado.');
    }

    public function update(UpdateConceptRequest $request, Concept $concept): RedirectResponse
    {
        $concept->update($request->validated());

        return redirect()->route('domains.show', $concept->topic->subdomain->domain_id)
            ->with('success', 'Conceito atualizado.');
    }

    public function destroy(Concept $concept): RedirectResponse
    {
        $this->authorize('delete', $concept);

        $domainId = $concept->topic->subdomain->domain_id;
        $concept->delete();

        return redirect()->route('domains.show', $domainId)
            ->with('success', 'Conceito removido.');
    }
}
