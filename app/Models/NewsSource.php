<?php

namespace App\Models;

use App\Entities\NewsSource as NewsSourceEntity;

class NewsSource extends NewsSourceEntity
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
