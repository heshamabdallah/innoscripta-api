<?php

namespace App\Repository;

use App\Contracts\AuthorRepositoryInterface;
use App\Models\NewsAuthor;

class AuthorRepository implements AuthorRepositoryInterface
{
    /**
     * Seed the authors from the news provider.
     *
     * @param  array<\App\Services\News\Contracts\NewsAuthorInterface> $authors
     * @return $this
     */
    public function seed(array $authors): static
    {
        // Seed unique authors only

        $carry = [];
        foreach ($authors as $author) {
            if (isset($carry[$author->getName()])) continue;

            $carry[$author->getName()] = [
                'name' => $author->getName(),
            ];
        }

        NewsAuthor::upsert($carry, ['name']);

        return $this;
    }

    /**
     * Get the IDs mapped by their names.
     *
     * @param  array<string> $names
     * @return array<string, int>
     */
    public function getIdsMappedByName(array $names): array
    {
        // Get unique names only
        $names = array_values(array_unique($names));

        return NewsAuthor::whereIn('name', $names)
            ->pluck('id', 'name')
            ->toArray();
    }
}
