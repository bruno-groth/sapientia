<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class BookController extends Controller
{
    public function index(): Response
    {
        $this->authorize('viewAny', Book::class);

        $books = Book::orderBy('title')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Books/Index', [
            'books' => $books,
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Book::class);

        return Inertia::render('Books/Create');
    }

    public function store(StoreBookRequest $request): RedirectResponse
    {
        $book = Book::create(array_merge(
            $request->validated(),
            ['tenant_id' => $request->user()->tenant_id]
        ));

        return redirect()->route('books.index')
            ->with('success', "Livro \"{$book->title}\" criado com sucesso.");
    }

    public function show(Book $book): Response
    {
        $this->authorize('view', $book);

        $book->load([
            'concepts.topic.subdomain.domain',
            'studySessions' => fn($q) => $q->whereNotNull('notes')->orderByDesc('date')->limit(10),
            'studySessions.concept'
        ]);

        return Inertia::render('Books/Show', [
            'book' => $book,
        ]);
    }

    public function edit(Book $book): Response
    {
        $this->authorize('update', $book);

        return Inertia::render('Books/Edit', [
            'book' => $book,
        ]);
    }

    public function update(UpdateBookRequest $request, Book $book): RedirectResponse
    {
        $book->update($request->validated());

        return redirect()->route('books.index')
            ->with('success', "Livro \"{$book->title}\" atualizado.");
    }

    public function destroy(Book $book): RedirectResponse
    {
        $this->authorize('delete', $book);

        $title = $book->title;
        $book->delete();

        return redirect()->route('books.index')
            ->with('success', "Livro \"{$title}\" removido.");
    }
}
