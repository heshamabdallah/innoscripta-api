<?php

namespace App\Services\News\Contracts;

interface NewsProviderInterface
{
    /**
     * Get the code of the news provider.
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Fetch news articles from the provider.
     *
     * @return \App\Services\News\Contracts\NewsFetchResponseInterface
     */
    public function fetch(): NewsFetchResponseInterface;
}
