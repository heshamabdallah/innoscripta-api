<?php

namespace App\Services\News\Providers\NewsApiOrg\Adapters;

use App\Services\News\Contracts\NewsSourceInterface;

class SourceAdapter implements NewsSourceInterface
{
    /**
     * Called when an instance is created.
     *
     * @return void
     */
    public function __construct(private array $data)
    {
        //
    }

    /**
     * Get the code of the news source.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->data['code'] ?? strtolower(str_replace(' ', '-', $this->getName()));
    }

    /**
     * Get the name of the news source.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->data['name'];
    }
}
