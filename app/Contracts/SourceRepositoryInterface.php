<?php

namespace App\Contracts;

use App\Models\NewsProvider;

interface SourceRepositoryInterface
{
    /**
     * Seed the sources from the news provider.
     *
     * @param  \App\Models\NewsProvider $provider
     * @param  array<\App\Services\News\Contracts\NewsSourceInterface> $sources
     * @return $this
     */
    public function seed(NewsProvider $provider, array $sources): static;

    /**
     * Get the IDs of sources by their codes.
     *
     * @param  array<string> $codes
     * @return array<string, int>
     */
    public function getSourcesIdsByCode(array $codes): array;
}
