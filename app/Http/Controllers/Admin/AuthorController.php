<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Admin\StoreAuthorRequest;
use App\Http\Requests\Admin\UpdateAuthorRequest;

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

    
    public function store(StoreAuthorRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile("image")) {
            $data["image"] = $request
                ->file("image")
                ->store("authors", "public");
        }

        $author = Author::create($data);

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

    
    public function update(
        UpdateAuthorRequest $request,
        Author $author,
    ): RedirectResponse {
        $data = $request->validated();

        if ($request->hasFile("image")) {
            if (
                $author->image &&
                Storage::disk("public")->exists($author->image)
            ) {
                Storage::disk("public")->delete($author->image);
            }
            $data["image"] = $request
                ->file("image")
                ->store("authors", "public");
        }
        $author->update($data);

        return redirect()
            ->route("admin.authors.show", $author)
            ->with("success", "Обновлено");
    }

    
    public function destroy(Author $author): RedirectResponse
    {
        if ($author->image && Storage::disk("public")->exists($author->image)) {
            Storage::disk("public")->delete($author->image);
        }

        $author->delete();

        return redirect()
            ->route("admin.authors.index")
            ->with("success", "Автор удалён");
    }
}
