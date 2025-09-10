<?php

namespace App\Services\News\Providers\NewsApiAi\Adapters;

use App\Services\News\Contracts\NewsArticleInterface;
use App\Services\News\Contracts\NewsFetchResponseInterface;

class FetchAdapter implements NewsFetchResponseInterface
{
    /**
     * List of news articles.
     *
     * @var array<\App\Services\News\Contracts\NewsArticleInterface>
     */
    protected $articles;

    /**
     * Called when an instance is created.
     *
     * @return void
     */
    public function __construct(private array $data)
    {
        //
    }

    /**
     * Get the list of news articles.
     *
     * @return array<\App\Services\News\Contracts\NewsArticleInterface>
     */
    public function getArticles(): array
    {
        if ($this->articles === null) {
            $this->articles = array_map(
                fn($item): NewsArticleInterface => new ArticleAdapter($item),
                $this->data['recentActivityArticles']['activity'],
            );
        }

        return $this->articles;
    }

    /**
     * Determine if there is a next page.
     *
     * @return bool
     */
    public function isNext(): bool
    {
        // TODO: to be implemented!
        return false;
    }
}
