<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('news_articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('summary')->nullable();
            $table->text('content')->nullable();
            $table->string('url')->unique();
            $table->string('author')->nullable();
            $table->string('category')->nullable();
            $table->text('avatar_url')->nullable();
            $table->json('metadata');
            $table->boolean('is_published')->default(true);
            $table->string('external_id')->index();

            $table->timestamp('published_at')->index();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreignId('news_source_id')
                ->constrained('news_sources')
                ->cascadeOnDelete();

            $table->foreignId('news_provider_id')
                ->constrained('news_providers')
                ->cascadeOnDelete();

            $table->unique([
                'news_source_id',
                'news_provider_id',
                'external_id',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news_articles');
    }
};
