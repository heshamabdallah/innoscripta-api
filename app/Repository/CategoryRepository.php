<?php

namespace App\Repository;

use App\Contracts\CategoryRepositoryInterface;
use App\Models\NewsCategory;

class CategoryRepository implements CategoryRepositoryInterface
{
    /**
     * Seed the categories from the news provider.
     *
     * @param  array<\App\Services\News\Contracts\NewsCategoryInterface> $categories
     * @return $this
     */
    public function seed(array $categories): static
    {
        // Seed unique categories only

        $carry = [];
        foreach ($categories as $category) {
            if (isset($carry[$category->getCode()])) continue;

            $carry[$category->getCode()] = [
                'name' => $category->getName(),
                'code' => $category->getCode(),
            ];
        }

        $records = array_values($carry);

        NewsCategory::upsert($records, ['code']);

        return $this;
    }

    /**
     * Get the IDs mapped by their codes.
     *
     * @param  array<string> $codes
     * @return array<string, int>
     */
    public function getIdsMappedByCode(array $codes): array
    {
        // Get unique codes only
        $codes = array_values(array_unique($codes));

        return NewsCategory::whereIn('code', $codes)
            ->pluck('id', 'code')
            ->toArray();
    }
}
