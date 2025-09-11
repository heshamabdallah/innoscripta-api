<?php

namespace App\Models;

use App\Entities\NewsAuthor as NewsAuthorEntity;

class NewsAuthor extends NewsAuthorEntity
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
    ];
}
