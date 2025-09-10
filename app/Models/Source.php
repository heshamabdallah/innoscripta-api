<?php

namespace App\Models;

use App\Entities\Source as SourceEntity;

class Source extends SourceEntity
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
