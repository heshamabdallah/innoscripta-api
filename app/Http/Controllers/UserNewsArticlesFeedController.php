<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserNewsArticleResource;
use App\Models\NewsArticle;
use Illuminate\Http\Request;

class UserNewsArticlesFeedController extends Controller
{
    /**
     * Get the user's news articles feed.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        $authorIds = $user->news_authors()->pluck('id')->toArray();
        $categoryIds = $user->news_categories()->pluck('id')->toArray();
        $sourceIds = $user->news_sources()->pluck('id')->toArray();

        $perPage = (int) $request->query('per_page', 15);
        $perPage = max(1, min(200, $perPage));

        $articles = NewsArticle::latest('published_at')
            ->with(['authors', 'categories', 'source'])
            // Load articles that match any of the user's preferences
            ->where(fn($query) => $query
                ->when($authorIds, fn($query) => $query->orWhereHas(
                    'authors',
                    fn($q) => $q->whereIn('id', $authorIds)
                ))
                ->when($categoryIds, fn($query) => $query->orWhereHas(
                    'categories',
                    fn($q) => $q->whereIn('id', $categoryIds)
                ))
                ->when($sourceIds, fn($query) => $query->orWhereHas(
                    'source',
                    fn($q) => $q->whereIn('id', $sourceIds)
                )))
            ->simplePaginate($perPage);

        return UserNewsArticleResource::collection($articles);
    }
}
