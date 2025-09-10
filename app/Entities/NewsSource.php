<?php

namespace App\Entities;

use App\Models\NewsArticle;
use App\Models\NewsProvider;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

abstract class NewsSource extends Model
{
    /**
     * Get articles associated with model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function articles(): HasMany
    {
        return $this->hasMany(NewsArticle::class);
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
}
