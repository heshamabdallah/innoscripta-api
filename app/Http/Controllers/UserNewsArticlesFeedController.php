<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserNewsArticleResource;
use App\Models\NewsArticle;

class UserNewsArticlesFeedController extends Controller
{
    /**
     * Get the user's news articles feed.
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke()
    {
        $articles = NewsArticle::latest('published_at')
            ->with(['authors', 'categories', 'source'])
            ->simplePaginate();

        return UserNewsArticleResource::collection($articles);
    }
}
