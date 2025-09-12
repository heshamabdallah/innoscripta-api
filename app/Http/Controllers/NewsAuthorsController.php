<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserNewsAuthorResource;
use App\Models\NewsAuthor;
use Illuminate\Http\Request;

class NewsAuthorsController extends Controller
{
    /**
     * Process user news preferences.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(Request $request)
    {
        $perPage = (int) $request->query('per_page', 15);
        $perPage = max(1, min(200, $perPage));

        $authors = NewsAuthor::simplePaginate($perPage);

        return UserNewsAuthorResource::collection($authors);
    }
}
