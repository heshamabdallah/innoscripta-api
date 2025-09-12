<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            NewsProvidersSeeder::class,
        ]);

        // Fetch news after seeding providers
        $this->command->call('news:fetch');
    }
}
