<?php

namespace App\Repository;

use App\Contracts\ArticleRepositoryInterface;
use App\Contracts\SourceRepositoryInterface;
use App\Models\NewsArticle;
use App\Models\NewsProvider;

class ArticleRepository implements ArticleRepositoryInterface
{
    /**
     * Create a new job instance.
     *
     * @param \App\Contracts\SourceRepositoryInterface $source
     * @return void
     */
    public function __construct(private SourceRepositoryInterface $source)
    {
        //
    }

    /**
     * Seed the articles from the news provider.
     *
     * @param  \App\Models\NewsProvider $provider
     * @param  array<\App\Services\News\Contracts\NewsArticleInterface> $articles
     * @return $this
     */
    public function seed(NewsProvider $provider, array $articles): static
    {
        // Seed sources first
        $sources = array_map(
            fn($article) => $article->getSource(),
            $articles
        );

        $this->source->seed($provider, $sources);

        $sourceCodes = array_map(
            fn($source): string => $source->getCode(),
            $sources
        );

        $sourceIds = $this->source->getSourcesIdsByCode($sourceCodes);

        $records = array_map(fn($article): array => [
            'title' => $article->getTitle(),
            'summary' => $article->getSummary(),
            'content' => $article->getContent(),
            'url' => $article->getUrl(),
            'author' => $article->getAuthor(),
            'category' => $article->getCategory(),
            'published_at' => $article->getPublishedAt(),
            'is_published' => $article->isPublished(),
            'external_id' => $article->getExternalId(),
            'avatar_url' => $article->getAvatarUrl(),
            'news_provider_id' => $provider->getKey(),
            'metadata' => json_encode($article->getMetadata()),
            'news_source_id' => $sourceIds[$article->getSource()->getCode()],
        ], $articles);

        NewsArticle::upsert($records, ['external_id']);

        return $this;
    }
}
