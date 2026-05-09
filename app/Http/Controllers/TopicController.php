<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTopicRequest;
use App\Http\Requests\UpdateTopicRequest;
use App\Models\Topic;
use Illuminate\Http\RedirectResponse;

class TopicController extends Controller
{
    public function store(StoreTopicRequest $request): RedirectResponse
    {
        $topic = Topic::create($request->validated());

        return redirect()->route('domains.show', $topic->subdomain->domain_id)
            ->with('success', 'Tópico criado.');
    }

    public function update(UpdateTopicRequest $request, Topic $topic): RedirectResponse
    {
        $topic->update($request->validated());

        return redirect()->route('domains.show', $topic->subdomain->domain_id)
            ->with('success', 'Tópico atualizado.');
    }

    public function destroy(Topic $topic): RedirectResponse
    {
        $this->authorize('delete', $topic);

        $domainId = $topic->subdomain->domain_id;
        $topic->delete();

        return redirect()->route('domains.show', $domainId)
            ->with('success', 'Tópico removido.');
    }
}
