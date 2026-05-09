<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubdomainRequest;
use App\Http\Requests\UpdateSubdomainRequest;
use App\Models\Domain;
use App\Models\Subdomain;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class SubdomainController extends Controller
{
    public function store(StoreSubdomainRequest $request): RedirectResponse
    {
        Subdomain::create($request->validated());

        $domain = Domain::findOrFail($request->validated()['domain_id']);

        return redirect()->route('domains.show', $domain)
            ->with('success', 'Subdomínio criado.');
    }

    public function update(UpdateSubdomainRequest $request, Subdomain $subdomain): RedirectResponse
    {
        $subdomain->update($request->validated());

        return redirect()->route('domains.show', $subdomain->domain_id)
            ->with('success', 'Subdomínio atualizado.');
    }

    public function destroy(Subdomain $subdomain): RedirectResponse
    {
        $this->authorize('delete', $subdomain);

        $domainId = $subdomain->domain_id;
        $subdomain->delete();

        return redirect()->route('domains.show', $domainId)
            ->with('success', 'Subdomínio removido.');
    }
}
