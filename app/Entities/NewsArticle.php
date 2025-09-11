<?php

namespace App\Entities;

use App\Models\NewsAuthor;
use App\Models\NewsProvider;
use App\Models\NewsSource;
use App\Models\NewsCategory;
use App\Pivots\NewsArticleAuthor;
use App\Pivots\NewsArticleCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

abstract class NewsArticle extends Model
{
    /**
     * Get the source related to the model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function source(): BelongsTo
    {
        return $this->belongsTo(NewsSource::class, 'news_source_id');
    }

    /**
     * Get the provider related to the model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(NewsProvider::class);
    }

    /**
     * Get the authors related to the model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(NewsAuthor::class, NewsArticleAuthor::class);
    }

    /**
     * Get the categories related to the model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(NewsCategory::class, NewsArticleCategory::class);
    }
}
