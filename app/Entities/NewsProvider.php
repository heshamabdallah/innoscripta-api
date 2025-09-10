<?php

namespace App\Entities;

use App\Models\NewsArticle;
use App\Models\NewsSource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

abstract class NewsProvider extends Model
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
     * Get sources associated with model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function sources(): HasMany
    {
        return $this->hasMany(NewsSource::class);
    }
}
