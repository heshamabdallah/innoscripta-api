<?php

namespace Database\Seeders;

use App\Enums\ProviderCode;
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
            ['name' => 'News API AI', 'code' => ProviderCode::NEWSAPI_AI],
            ['name' => 'News API Org', 'code' => ProviderCode::NEWSAPI_ORG],
            ['name' => 'New York Times', 'code' => ProviderCode::NY_TIMES],
        ];

        NewsProvider::upsert($providers, ['code']);
    }
}
