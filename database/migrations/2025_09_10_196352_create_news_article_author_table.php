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
        Schema::create('news_article_author', function (Blueprint $table) {
            $table->foreignId('news_article_id')
                ->constrained('news_articles')
                ->cascadeOnDelete();

            $table->foreignId('news_author_id')
                ->constrained('news_authors')
                ->cascadeOnDelete();

            $table->unique(['news_article_id', 'news_author_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news_article_author');
    }
};
