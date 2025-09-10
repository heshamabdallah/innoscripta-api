<?php

namespace App\Jobs;

use App\Contracts\ArticleRepositoryInterface;
use App\Models\NewsProvider;
use App\Services\News\Contracts\NewsProviderInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessNewsProviderFetch implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     *
     * @param \App\Services\News\Contracts\NewsProviderInterface $provider
     * @return void
     */
    public function __construct(private NewsProviderInterface $provider)
    {
        // Run the job on the 'news' queue to separate it from other jobs
        $this->onQueue('news');
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(ArticleRepositoryInterface $article): void
    {
        $result = $this->provider->fetch();

        $provider = NewsProvider::where('code', $this->provider->getCode())
            ->firstOrFail();

        $article->seed($provider, $result->getArticles());
    }
}
