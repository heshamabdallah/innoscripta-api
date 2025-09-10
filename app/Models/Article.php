<?php

namespace App\Models;

use App\Casts\Jsonable;
use App\Entities\Article as ArticleEntity;

class Article extends ArticleEntity
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'provider_id',
        'title',
        'summary',
        'content',
        'url',
        'author',
        'category',
        'published_at',
        'metadata',
        'is_published',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'metadata' => Jsonable::class,
    ];
}
