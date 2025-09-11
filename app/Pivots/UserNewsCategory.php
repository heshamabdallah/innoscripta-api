<?php

namespace App\Pivots;

use Illuminate\Database\Eloquent\Relations\Pivot;

class UserNewsCategory extends Pivot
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
