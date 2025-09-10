<?php

namespace App\Services\News\Providers\NewsApiAi;

use App\Enums\ProviderCode;
use App\Services\News\Contracts\NewsFetchResponseInterface;
use App\Services\News\Contracts\NewsProviderInterface;
use App\Services\News\Providers\NewsApiAi\Adapters\FetchAdapter;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

// @see: https://newsapi.ai/documentation/sandbox
class NewsApiAiProvider implements NewsProviderInterface
{
    /**
     * The API key for authenticating requests.
     *
     * @var string
     */
    protected string $apiKey;

    /**
     * The base URL for the News API.
     *
     * @var string
     */
    protected string $baseUrl;

    /**
     * Called when an instance is created.
     *
     * @return void
     */
    public function __construct()
    {
        $this->apiKey = config('news.newsapi_ai.key');
        $this->baseUrl = config('news.newsapi_ai.base_url');
    }

    /**
     * Get the code of the news provider.
     *
     * @return string
     */
    public function getCode(): string
    {
        return ProviderCode::NEWSAPI_AI->value;
    }

    /**
     * Fetch news articles from the provider.
     *
     * @return \App\Services\News\Contracts\NewsFetchResponseInterface
     */
    public function fetch(): NewsFetchResponseInterface
    {
        $response = $this->http()->get('/minuteStreamArticles', [
            // TODO: handle filters dynamically
            'recentActivityArticlesMaxArticleCount' => 100,
            // Fetch articles updated in the last 3 hours.
            'recentActivityArticlesUpdatesAfterMinsAgo' => 60 * 3,
            'query' => [
                '$query' => [
                    'locationUri' => 'http://en.wikipedia.org/wiki/United_States',
                ],
            ],
        ]);

        return new FetchAdapter($response->json());
    }

    /**
     * Get a new HTTP client instance.
     *
     * @return \Illuminate\Http\Client\PendingRequest
     */
    protected function http(): PendingRequest
    {
        return Http::baseUrl($this->baseUrl)
            ->acceptJson()
            ->withQueryParameters([
                'apiKey' => $this->apiKey,
            ]);
    }
}
