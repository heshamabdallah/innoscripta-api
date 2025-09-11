<?php

namespace App\Services\News\Contracts;

use Carbon\Carbon;

interface NewsArticleInterface
{
    /**
     * Get the external ID of the article.
     *
     * @return string
     */
    public function getExternalId(): string;

    /**
     * Get the title of the article.
     *
     * @return string
     */
    public function getTitle(): string;

    /**
     * Get the summary of the article.
     *
     * @return string|null
     */
    public function getSummary(): ?string;

    /**
     * Get the content of the article.
     *
     * @return string|null
     */
    public function getContent(): ?string;

    /**
     * Get the URL of the article.
     *
     * @return string
     */
    public function getUrl(): string;

    /**
     * Get the authors of the article.
     *
     * @return array<\App\Services\News\Contracts\NewsAuthorInterface>
     */
    public function getAuthors(): array;

    /**
     * Get the categories of the article.
     *
     * @return array<\App\Services\News\Contracts\NewsCategoryInterface>
     */
    public function getCategories(): array;

    /**
     * Get the published date of the article.
     *
     * @return \Carbon\Carbon
     */
    public function getPublishedAt(): Carbon;

    /**
     * Get the metadata of the article.
     *
     * @return array
     */
    public function getMetadata(): array;

    /**
     * Determine if the article is published.
     *
     * @return bool
     */
    public function isPublished(): bool;

    /**
     * Get the avatar URL of the article.
     *
     * @return string|null
     */
    public function getAvatarUrl(): ?string;

    /**
     * Get the source of the article.
     *
     * @return \App\Services\News\Contracts\NewsSourceInterface
     */
    public function getSource(): NewsSourceInterface;
}
