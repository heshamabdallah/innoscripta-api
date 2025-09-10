<?php

namespace App\Services\News\Contracts;

interface NewsFetchResponseInterface
{
    /**
     * Get the list of news articles.
     *
     * @return array<\App\Services\News\Contracts\NewsArticleInterface>
     */
    public function getArticles(): array;

    // /**
    //  * Get the next page response.
    //  *
    //  * @return \App\Services\News\Contracts\NewsFetchResponseInterface
    //  */
    // public function getNext(): NewsFetchResponseInterface;

    /**
     * Determine if there is a next page.
     *
     * @return bool
     */
    public function isNext(): bool;
}
