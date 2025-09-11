<?php

namespace App\Providers;

use App\Contracts\ArticleRepositoryInterface;
use App\Contracts\AuthorRepositoryInterface;
use App\Contracts\CategoryRepositoryInterface;
use App\Contracts\SourceRepositoryInterface;
use App\Repository\ArticleRepository;
use App\Repository\AuthorRepository;
use App\Repository\CategoryRepository;
use App\Repository\SourceRepository;
use App\Services\News\Providers\NewsApiAi\NewsApiAiProvider;
use App\Services\News\Providers\NewsApiOrg\NewsApiOrgProvider;
use App\Services\News\Providers\NyTimes\NyTimesProvider;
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
            $app->make(NewsApiAiProvider::class),
            $app->make(NewsApiOrgProvider::class),
            $app->make(NyTimesProvider::class),
        ]);

        $this->app->singleton(ArticleRepositoryInterface::class, ArticleRepository::class);

        $this->app->singleton(AuthorRepositoryInterface::class, AuthorRepository::class);

        $this->app->singleton(CategoryRepositoryInterface::class, CategoryRepository::class);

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
