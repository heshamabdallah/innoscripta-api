<?php

namespace App\Providers;

use App\Contracts\ArticleRepositoryInterface;
use App\Contracts\SourceRepositoryInterface;
use App\Repository\ArticleRepository;
use App\Repository\SourceRepository;
use App\Services\News\Providers\NewsApi\NewsApiProvider;
use Illuminate\Support\ServiceProvider;

class NewsServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        $this->app->singleton('news.providers', fn($app): array => [
            $app->make(NewsApiProvider::class),
        ]);

        $this->app->singleton(ArticleRepositoryInterface::class, ArticleRepository::class);

        $this->app->singleton(SourceRepositoryInterface::class, SourceRepository::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        //
    }
}
