<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserNewsAuthorResource;
use App\Models\NewsAuthor;

class NewsAuthorsController extends Controller
{
    /**
     * Process user news preferences.
     *
     * @return \Illuminate\Contracts\Pagination\Paginator
     */
    public function __invoke()
    {
        $authors = NewsAuthor::simplePaginate();

        return UserNewsAuthorResource::collection($authors);
    }
}
