<?php

namespace App\Repository;

use App\Contracts\ArticleRepositoryInterface;
use App\Contracts\AuthorRepositoryInterface;
use App\Contracts\CategoryRepositoryInterface;
use App\Contracts\SourceRepositoryInterface;
use App\Models\NewsArticle;
use App\Models\NewsProvider;
use Illuminate\Support\Facades\DB;

class ArticleRepository implements ArticleRepositoryInterface
{
    /**
     * Called when an instance is created.
     *
     * @param \App\Contracts\AuthorRepositoryInterface $author
     * @param \App\Contracts\CategoryRepositoryInterface $category
     * @param \App\Contracts\SourceRepositoryInterface $source
     * @return void
     */
    public function __construct(
        private AuthorRepositoryInterface $author,
        private CategoryRepositoryInterface $category,
        private SourceRepositoryInterface $source,
    ) {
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
        if (! $articles) return $this;

        $sourceIds = $this->seedSources($provider, $articles);

        $records = array_map(fn($article): array => [
            'title' => $article->getTitle(),
            'summary' => $article->getSummary(),
            'content' => $article->getContent(),
            'url' => $article->getUrl(),
            'published_at' => $article->getPublishedAt(),
            'is_published' => $article->isPublished(),
            'external_id' => $article->getExternalId(),
            'avatar_url' => $article->getAvatarUrl(),
            'news_provider_id' => $provider->getKey(),
            'metadata' => json_encode($article->getMetadata()),
            'news_source_id' => $sourceIds[$article->getSource()->getCode()],
        ], $articles);

        NewsArticle::upsert($records, ['external_id']);

        // Fetch IDs for the newly inserted/updated articles
        $externalIds = array_map(fn($a) => $a->getExternalId(), $articles);

        $articleIds = $provider->articles()
            ->whereIn('external_id', $externalIds)
            ->pluck('id', 'external_id')
            ->toArray();

        $this->associateCategories($articleIds, $articles);

        $this->associateAuthors($articleIds, $articles);

        return $this;
    }

    /**
     * Seed the sources from the articles.
     *
     * @param  \App\Models\NewsProvider $provider
     * @param  array<\App\Services\News\Contracts\NewsArticleInterface> $articles
     * @return array<string, int>
     */
    protected function seedSources(NewsProvider $provider, array $articles): array
    {
        $sources = array_map(
            fn($article) => $article->getSource(),
            $articles
        );

        $this->source->seed($provider, $sources);

        $sourceCodes = array_map(
            fn($source): string => $source->getCode(),
            $sources
        );

        return $this->source->getIdsMappedByCode($sourceCodes);
    }

    /**
     * Seed the categories from the articles.
     *
     * @param  array<\App\Services\News\Contracts\NewsArticleInterface> $articles
     * @return array<string, int>
     */
    protected function seedCategories(array $articles): array
    {
        $categories = array_reduce(
            $articles,
            fn(array $carry, $article) =>
            [...$carry, ...$article->getCategories()],
            [],
        );

        $this->category->seed($categories);

        $categoryCodes = array_map(
            fn($category): string => $category->getCode(),
            $categories
        );

        return $this->category->getIdsMappedByCode($categoryCodes);
    }

    /**
     * Seed the authors from the articles.
     *
     * @param  array<\App\Services\News\Contracts\NewsArticleInterface> $articles
     * @return array<string, int>
     */
    protected function seedAuthors(array $articles): array
    {
        $authors = array_reduce(
            $articles,
            fn(array $carry, $article) =>
            [...$carry, ...$article->getAuthors()],
            [],
        );

        $this->author->seed($authors);

        $authorNames = array_map(
            fn($author): string => $author->getName(),
            $authors
        );

        return $this->author->getIdsMappedByName($authorNames);
    }

    /**
     * Associate categories with articles.
     *
     * @param  array<string, int> $articleIds
     * @param  array<\App\Services\News\Contracts\NewsArticleInterface> $articles
     */
    protected function associateCategories(array $articleIds, array $articles): void
    {
        $categoryIds = $this->seedCategories($articles);

        if (! $categoryIds) return;

        $records = [];
        foreach ($articles as $article) {
            $articleId = $articleIds[$article->getExternalId()];

            foreach ($article->getCategories() as $category) {
                $records[] = [
                    'news_article_id'  => $articleId,
                    'news_category_id' => $categoryIds[$category->getCode()],
                ];
            }
        }

        DB::table('news_article_category')->upsert(
            $records,
            ['news_article_id', 'news_category_id']
        );
    }

    /**
     * Associate authors with articles.
     *
     * @param  array<string, int> $articleIds
     * @param  array<\App\Services\News\Contracts\NewsArticleInterface> $articles
     */
    protected function associateAuthors(array $articleIds, array $articles): void
    {
        $authorIds = $this->seedAuthors($articles);

        if (! $authorIds) return;

        $records = [];
        foreach ($articles as $article) {
            $articleId = $articleIds[$article->getExternalId()];

            foreach ($article->getAuthors() as $author) {
                $records[] = [
                    'news_article_id'  => $articleId,
                    'news_author_id' => $authorIds[$author->getName()],
                ];
            }
        }

        DB::table('news_article_author')->upsert(
            $records,
            ['news_article_id', 'news_author_id']
        );
    }
}
