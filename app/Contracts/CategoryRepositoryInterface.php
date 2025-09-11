<?php

namespace App\Contracts;

interface CategoryRepositoryInterface
{
    /**
     * Seed the categories from the news provider.
     *
     * @param  array<\App\Services\News\Contracts\NewsCategoryInterface> $categories
     * @return $this
     */
    public function seed(array $categories): static;

    /**
     * Get the IDs mapped by their codes.
     *
     * @param  array<string> $codes
     * @return array<string, int>
     */
    public function getIdsMappedByCode(array $codes): array;
}
