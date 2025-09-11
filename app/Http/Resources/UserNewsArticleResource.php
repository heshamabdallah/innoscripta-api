<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserNewsArticleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            ...$this->only([
                'id',
                'title',
                'summary',
                'content',
                'url',
                'published_at',
                'is_published',
                'avatar_url',
            ]),
            'authors' => UserNewsAuthorResource::collection($this->whenLoaded('authors')),
            'categories' => UserNewsCategoryResource::collection($this->whenLoaded('categories')),
            'source' => $this->whenLoaded(
                'source',
                fn() => new UserNewsSourceResource($this->source)
            ),
        ];
    }
}
