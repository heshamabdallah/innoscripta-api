<?php

namespace App\Models;

use App\Casts\Jsonable;
use App\Entities\NewsArticle as NewsArticleEntity;

class NewsArticle extends NewsArticleEntity
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'summary',
        'content',
        'url',
        'author',
        'category',
        'published_at',
        'metadata',
        'is_published',
        'external_id',
        'avatar_url',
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
