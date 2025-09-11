<?php

namespace App\Services\News\Providers\NewsApiOrg\Adapters;

use App\Services\News\Contracts\NewsArticleInterface;
use App\Services\News\Contracts\NewsSourceInterface;
use Carbon\Carbon;

class ArticleAdapter implements NewsArticleInterface
{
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
     * Get the external ID of the article.
     *
     * @return string
     */
    public function getExternalId(): string
    {
        // The News API provider doesn't provide unique IDs for articles.
        // Try to create unique article ID.

        $articleId = md5(implode('_', [
            $this->getUrl(),
            $this->getTitle(),
            $this->getPublishedAt()->getTimestampMs(),
        ]));

        return $articleId;
    }

    /**
     * Get the title of the article.
     *
     * @return string
     */
    public function getTitle(): string
    {
        return $this->data['title'];
    }

    /**
     * Get the summary of the article.
     *
     * @return string|null
     */
    public function getSummary(): ?string
    {
        return $this->data['description'] ?? null;
    }

    /**
     * Get the content of the article.
     *
     * @return string|null
     */
    public function getContent(): ?string
    {
        return $this->data['content'] ?? null;
    }

    /**
     * Get the URL of the article.
     *
     * @return string
     */
    public function getUrl(): string
    {
        return $this->data['url'];
    }

    /**
     * Get the authors of the article.
     *
     * @return array<\App\Services\News\Contracts\NewsAuthorInterface>
     */
    public function getAuthors(): array
    {
        $author = $this->data['author'] ?? null;

        if ($author) {
            return [
                new AuthorAdapter([
                    'name' => $author,
                ]),
            ];
        }

        return [];
    }

    /**
     * Get the categories of the article.
     *
     * @return array<\App\Services\News\Contracts\NewsCategoryInterface>
     */
    public function getCategories(): array
    {
        return [];
    }

    /**
     * Get the published date of the article.
     *
     * @return \Carbon\Carbon
     */
    public function getPublishedAt(): Carbon
    {
        return Carbon::parse($this->data['publishedAt']);
    }

    /**
     * Get the metadata of the article.
     *
     * @return array
     */
    public function getMetadata(): array
    {
        return $this->data;
    }

    /**
     * Determine if the article is published.
     *
     * @return bool
     */
    public function isPublished(): bool
    {
        return true;
    }

    /**
     * Get the avatar URL of the article.
     *
     * @return string|null
     */
    public function getAvatarUrl(): ?string
    {
        return $this->data['urlToImage'] ?? null;
    }

    /**
     * Get the source of the article.
     *
     * @return \App\Services\News\Contracts\NewsSourceInterface
     */
    public function getSource(): NewsSourceInterface
    {
        return new SourceAdapter($this->data['source']);
    }
}
