<?php

namespace App\Models;

use App\Entities\NewsProvider as NewsProviderEntity;

class NewsProvider extends NewsProviderEntity
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'code',
    ];
}
