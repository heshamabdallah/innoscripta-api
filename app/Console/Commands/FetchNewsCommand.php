<?php

namespace App\Console\Commands;

use App\Jobs\ProcessNewsProviderFetch;
use Illuminate\Console\Command;

class FetchNewsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'news:fetch';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch news from providers';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(): int
    {
        $this->info('Dispatch fetching news from providers...');

        // Resolve providers from service container

        /** @var array<\App\Services\News\Contracts\NewsProviderInterface> $providers */
        $providers = app('news.providers');

        foreach ($providers as $provider) {
            $this->info("Dispatch fetching news from provider: {$provider->getCode()}");

            dispatch(new ProcessNewsProviderFetch($provider));
        }

        $this->info('Dispatch fetching news from providers completed.');

        return self::SUCCESS;
    }
}
