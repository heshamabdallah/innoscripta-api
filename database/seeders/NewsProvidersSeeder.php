<?php

namespace Database\Seeders;

use App\Enums\ProviderName;
use App\Models\NewsProvider;
use Illuminate\Database\Seeder;

class NewsProvidersSeeder extends Seeder
{
    /**
     * Seed the news providers table.
     *
     * @return void
     */
    public function run(): void
    {
        $providers = [
            ['name' => 'News API', 'code' => ProviderName::NEWS_API],
        ];

        NewsProvider::upsert($providers, ['code']);
    }
}
