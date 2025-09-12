<?php

namespace App\Services\News\Providers\NyTimes\Adapters;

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
        return $this->data['_id'];
    }

    /**
     * Get the title of the article.
     *
     * @return string
     */
    public function getTitle(): string
    {
        return $this->data['headline']['main'];
    }

    /**
     * Get the summary of the article.
     *
     * @return string|null
     */
    public function getSummary(): ?string
    {
        return $this->data['abstract'] ?? null;
    }

    /**
     * Get the content of the article.
     *
     * @return string|null
     */
    public function getContent(): ?string
    {
        return $this->data['snippet'] ?? null;
    }

    /**
     * Get the URL of the article.
     *
     * @return string
     */
    public function getUrl(): string
    {
        return $this->data['web_url'];
    }

    /**
     * Get the authors of the article.
     *
     * @return array<\App\Services\News\Contracts\NewsAuthorInterface>
     */
    public function getAuthors(): array
    {
        $authors = $this->data['byline']['original'] ?? '';

        $authors = trim(ltrim($authors, 'By '));

        $authors = explode(',', $authors);

        $authors = array_filter($authors, fn($author) => ! empty(trim($author)));

        return array_map(
            fn(string $author) => new AuthorAdapter([
                'name' => $author,
            ]),
            $authors
        );
    }

    /**
     * Get the categories of the article.
     *
     * @return array<\App\Services\News\Contracts\NewsCategoryInterface>
     */
    public function getCategories(): array
    {
        $categories = [
            $this->data['subsection_name'],
            $this->data['news_desk'],
            $this->data['subsection_name'],
        ];

        $categories = array_filter($categories, fn($value) => ! empty(trim($value)));

        $categories = array_values(array_unique($categories));

        return array_map(
            fn($category) => new CategoryAdapter([
                'name' => $category,
            ]),
            $categories
        );
    }

    /**
     * Get the published date of the article.
     *
     * @return \Carbon\Carbon
     */
    public function getPublishedAt(): Carbon
    {
        return Carbon::parse($this->data['pub_date']);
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
        return $this->data['multimedia']['default']['url'] ?? null;
    }

    /**
     * Get the source of the article.
     *
     * @return \App\Services\News\Contracts\NewsSourceInterface
     */
    public function getSource(): NewsSourceInterface
    {
        return new SourceAdapter($this->data);
    }
}
