<?php

namespace App\Contracts;

interface AuthorRepositoryInterface
{
    /**
     * Seed the authors from the news provider.
     *
     * @param  array<\App\Services\News\Contracts\NewsAuthorInterface> $authors
     * @return $this
     */
    public function seed(array $authors): static;

    /**
     * Get the IDs mapped by their names.
     *
     * @param  array<string> $names
     * @return array<string, int>
     */
    public function getIdsMappedByName(array $names): array;
}
