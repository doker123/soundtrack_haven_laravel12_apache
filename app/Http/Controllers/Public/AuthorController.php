<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Service\Public\AuthorService;
use Illuminate\Contracts\View\View;

class AuthorController extends Controller
{
    public function show(Author $author, AuthorService $authorService): View
    {
        $author = $authorService->getAuthorDetails($author);

        return view('public.authors.show', compact('author'));
    }
}
