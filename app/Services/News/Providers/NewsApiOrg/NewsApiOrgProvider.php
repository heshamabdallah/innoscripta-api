<?php

namespace App\Services\News\Providers\NewsApiOrg;

use App\Enums\ProviderCode;
use App\Services\News\Contracts\NewsFetchResponseInterface;
use App\Services\News\Contracts\NewsProviderInterface;
use App\Services\News\Providers\NewsApiOrg\Adapters\FetchAdapter;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

// @see: https://newsapi.org/docs
class NewsApiOrgProvider implements NewsProviderInterface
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
        $this->apiKey = config('news.newsapi_org.key');
        $this->baseUrl = config('news.newsapi_org.base_url');
    }

    /**
     * Get the code of the news provider.
     *
     * @return string
     */
    public function getCode(): string
    {
        return ProviderCode::NEWSAPI_ORG->value;
    }

    /**
     * Fetch news articles from the provider.
     *
     * @return \App\Services\News\Contracts\NewsFetchResponseInterface
     */
    public function fetch(): NewsFetchResponseInterface
    {
        $response = $this->http()->get('/top-headlines', [
            // TODO: handle filters dynamically
            'country' => 'us',
            'pageSize' => 100,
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
            ->withHeaders([
                'X-Api-Key' => $this->apiKey,
            ]);
    }
}
