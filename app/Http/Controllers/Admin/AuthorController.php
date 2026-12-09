<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAuthorRequest;
use App\Http\Requests\Admin\UpdateAuthorRequest;
use App\Models\Author;
use App\Service\Admin\AuthorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthorController extends Controller
{
    public function index(): View
    {
        $authors = Author::withCount(["albums", "tracks"])
            ->latest()
            ->paginate(15);

        return view("admin.authors.index", compact("authors"));
    }

    public function create(): View
    {
        return view("admin.authors.create");
    }

    public function store(StoreAuthorRequest $request, AuthorService $authorService,): RedirectResponse
    {
        $author = $authorService->create(
            $request->validated(),
            $request->file("image"),
        );
        return redirect()
            ->route("admin.authors.show", $author)
            ->with("success", "Автор создан");
    }

    public function show(Author $author): View
    {
        $author->load([
            "albums" => fn($q) => $q->with("status")->orderBy("position"),
        ]);

        return view("admin.authors.show", compact("author"));
    }

    public function edit(Author $author): View
    {
        return view("admin.authors.edit", compact("author"));
    }

    public function update(UpdateAuthorRequest $request, Author $author, AuthorService $authorService,): RedirectResponse {
        $authorService->update(
            $author,
            $request->validated(),
            $request->file("image"),
        );

        return redirect()
            ->route("admin.authors.show", $author)
            ->with("success", "Обновлено");
    }

    public function destroy(Author $author, AuthorService $authorService,): RedirectResponse
    {
        $authorService->delete($author);

        return redirect()
            ->route("admin.authors.index")
            ->with("success", "Автор удалён");
    }
}
