<?php

namespace App\Contracts;

use App\Models\NewsProvider;

interface ArticleRepositoryInterface
{
    /**
     * Seed the articles from the news provider.
     *
     * @param  \App\Models\NewsProvider $provider
     * @param  array<\App\Services\News\Contracts\NewsArticleInterface> $articles
     * @return $this
     */
    public function seed(NewsProvider $provider, array $articles): static;
}
