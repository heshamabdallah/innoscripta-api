<?php

namespace App\Pivots;

use Illuminate\Database\Eloquent\Relations\Pivot;

class NewsArticleCategory extends Pivot
{
    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = null;
}
