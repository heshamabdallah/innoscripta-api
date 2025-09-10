<?php

namespace App\Repository;

use App\Contracts\SourceRepositoryInterface;
use App\Models\NewsProvider;
use App\Models\NewsSource;

class SourceRepository implements SourceRepositoryInterface
{
    /**
     * Seed the sources from the news provider.
     *
     * @param  \App\Models\NewsProvider $provider
     * @param  array<\App\Services\News\Contracts\NewsSourceInterface> $sources
     * @return $this
     */
    public function seed(NewsProvider $provider, array $sources): static
    {
        // Seed unique sources only

        $carry = [];
        foreach ($sources as $source) {
            if (isset($carry[$source->getCode()])) continue;

            $carry[$source->getCode()] = [
                'name' => $source->getName(),
                'code' => $source->getCode(),
                'news_provider_id' => $provider->getKey(),
            ];
        }

        $records = array_values($carry);

        NewsSource::upsert($records, ['code']);

        return $this;
    }

    /**
     * Get the IDs of sources by their codes.
     *
     * @param  array<string> $codes
     * @return array<string, int>
     */
    public function getSourcesIdsByCode(array $codes): array
    {
        /** @var \Illuminate\Support\Collection $models */
        $models = NewsSource::whereIn('code', $codes)
            ->get(['id', 'code']);

        return $models->mapWithKeys(fn(NewsSource $model): array => [
            $model->code => $model->getKey(),
        ])->toArray();
    }
}
