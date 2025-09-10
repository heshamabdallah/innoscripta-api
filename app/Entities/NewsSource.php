<?php

namespace App\Entities;

use App\Models\NewsArticle;
use Illuminate\Database\Eloquent\Model;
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
}
