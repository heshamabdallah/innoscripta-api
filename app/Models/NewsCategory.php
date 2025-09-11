<?php

namespace App\Models;

use App\Entities\NewsCategory as NewsCategoryEntity;

class NewsCategory extends NewsCategoryEntity
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'name',
    ];
}
