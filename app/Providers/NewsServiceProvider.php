<?php

namespace App\Providers;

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
