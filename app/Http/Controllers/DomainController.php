<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDomainRequest;
use App\Http\Requests\UpdateDomainRequest;
use App\Models\Domain;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class DomainController extends Controller
{
    public function index(): Response
    {
        $this->authorize('viewAny', Domain::class);

        $domains = Domain::withCount(['subdomains'])
            ->orderByDesc('priority')
            ->orderBy('name')
            ->paginate(20);

        return Inertia::render('Knowledge/Domains/Index', [
            'domains' => $domains,
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Domain::class);

        return Inertia::render('Knowledge/Domains/Create');
    }

    public function store(StoreDomainRequest $request): RedirectResponse
    {
        Domain::create($request->validated());

        return redirect()->route('domains.index')
            ->with('success', 'Domínio criado com sucesso.');
    }

    public function show(Domain $domain): Response
    {
        $this->authorize('view', $domain);

        $domain->load([
            'subdomains' => function ($q) {
                $q->orderBy('order')->with([
                    'topics' => function ($q) {
                        $q->orderBy('order')->with([
                            'concepts' => fn ($q) => $q->orderBy('order'),
                        ]);
                    },
                ]);
            },
        ]);

        return Inertia::render('Knowledge/Domains/Show', [
            'domain' => $domain,
        ]);
    }

    public function edit(Domain $domain): Response
    {
        $this->authorize('update', $domain);

        return Inertia::render('Knowledge/Domains/Edit', [
            'domain' => $domain,
        ]);
    }

    public function update(UpdateDomainRequest $request, Domain $domain): RedirectResponse
    {
        $domain->update($request->validated());

        return redirect()->route('domains.show', $domain)
            ->with('success', 'Domínio atualizado.');
    }

    public function destroy(Domain $domain): RedirectResponse
    {
        $this->authorize('delete', $domain);

        $domain->delete();

        return redirect()->route('domains.index')
            ->with('success', 'Domínio removido.');
    }
}
