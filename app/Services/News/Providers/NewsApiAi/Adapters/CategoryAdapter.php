<?php

namespace App\Services\News\Providers\NewsApiAi\Adapters;

use App\Services\News\Contracts\NewsCategoryInterface;

class CategoryAdapter implements NewsCategoryInterface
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
     * Get the code of the article category.
     *
     * @return string
     */
    public function getCode(): string
    {
        return strtolower(str_replace(' ', '-', $this->getName()));
    }

    /**
     * Get the name of the article category.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->data['name'];
    }
}
