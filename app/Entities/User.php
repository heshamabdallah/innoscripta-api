<?php

namespace App\Entities;

use App\Models\NewsAuthor;
use App\Models\NewsCategory;
use App\Models\NewsSource;
use App\Pivots\UserNewsAuthor;
use App\Pivots\UserNewsCategory;
use App\Pivots\UserNewsSource;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

abstract class User extends Authenticatable
{
    /**
     * Get the news authors related to the model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function news_authors(): BelongsToMany
    {
        return $this->belongsToMany(NewsAuthor::class, UserNewsAuthor::class);
    }

    /**
     * Get the news categories related to the model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function news_categories(): BelongsToMany
    {
        return $this->belongsToMany(NewsCategory::class, UserNewsCategory::class);
    }

    /**
     * Get the news sources related to the model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function news_sources(): BelongsToMany
    {
        return $this->belongsToMany(NewsSource::class, UserNewsSource::class);
    }
}
