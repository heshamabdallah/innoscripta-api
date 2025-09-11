<?php

namespace App\Services\News\Contracts;

interface NewsCategoryInterface
{
    /**
     * Get the code of the article category.
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get the name of the article category.
     *
     * @return string
     */
    public function getName(): string;
}
