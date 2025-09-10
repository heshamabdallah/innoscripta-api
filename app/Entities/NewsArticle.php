<?php

namespace App\Entities;

use App\Models\NewsProvider;
use App\Models\NewsSource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

abstract class NewsArticle extends Model
{
    /**
     * Get the source related to the model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function source(): BelongsTo
    {
        return $this->belongsTo(NewsSource::class);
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
