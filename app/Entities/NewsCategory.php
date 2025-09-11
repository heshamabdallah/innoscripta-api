<?php

namespace App\Entities;

use App\Models\NewsArticle;
use App\Pivots\NewsArticleCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

abstract class NewsCategory extends Model
{
    /**
     * Get the articles related to the model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function articles(): BelongsToMany
    {
        return $this->belongsToMany(NewsArticle::class, NewsArticleCategory::class);
    }
}
