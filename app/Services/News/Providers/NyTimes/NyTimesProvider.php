<?php

namespace App\Services\News\Providers\NyTimes;

use App\Enums\ProviderCode;
use App\Services\News\Contracts\NewsFetchResponseInterface;
use App\Services\News\Contracts\NewsProviderInterface;
use App\Services\News\Providers\NyTimes\Adapters\FetchAdapter;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

// @see: https://developer.nytimes.com/apis
class NyTimesProvider implements NewsProviderInterface
{
    /**
     * The API key for authenticating requests.
     *
     * @var string
     */
    protected string $apiKey;

    /**
     * The API secret for authenticating requests.
     *
     * @var string
     */
    protected string $apiSecret;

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
        $this->apiKey = config('news.nytimes.key');
        $this->apiSecret = config('news.nytimes.secret');
        $this->baseUrl = config('news.nytimes.base_url');
    }

    /**
     * Get the code of the news provider.
     *
     * @return string
     */
    public function getCode(): string
    {
        return ProviderCode::NY_TIMES->value;
    }

    /**
     * Fetch news articles from the provider.
     *
     * @return \App\Services\News\Contracts\NewsFetchResponseInterface
     *
     * @api: https://developer.nytimes.com/docs/articlesearch-product/1/overview
     */
    public function fetch(): NewsFetchResponseInterface
    {
        // The Article Search API returns a max of 10 results at a time.
        $response = $this->http()->get('/search/v2/articlesearch.json', [
            // TODO: handle filters dynamically
            'q' => 'election',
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
                'api-key' => $this->apiKey,
            ]);
    }
}
