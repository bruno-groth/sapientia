<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDomainRequest;
use App\Http\Requests\UpdateDomainRequest;
use App\Models\Domain;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

use App\Services\ProgressService;

class DomainController extends Controller
{
    public function __construct(
        private readonly ProgressService $progressService
    ) {}

    public function create(): Response
    {
        $this->authorize('create', Domain::class);

        return Inertia::render('Knowledge/Domains/Create');
    }

    public function store(StoreDomainRequest $request): RedirectResponse
    {
        $user = $request->user();

        Domain::create(array_merge($request->validated(), [
            'tenant_id' => $user->tenant_id,
            'priority'  => $request->validated()['priority'] ?? 3,
            'is_active' => $request->validated()['is_active'] ?? true,
        ]));

        return redirect()->route('domains.index')
            ->with('success', 'Domínio criado.');
    }

    public function index(): Response
    {
        $this->authorize('viewAny', Domain::class);

        $user = auth()->user();

        return Inertia::render('Knowledge/Domains/Index', [
            'domains' => [
                'data' => $this->progressService->domainProgress($user),
                'links' => [], // Simplifying for now as domainProgress returns all active
                'last_page' => 1
            ],
        ]);
    }

    public function show(Domain $domain): Response
    {
        $this->authorize('view', $domain);

        $user = auth()->user();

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
