<?php

namespace App\Services\News\Contracts;

interface NewsSourceInterface
{
    /**
     * Get the code of the news source.
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get the name of the news source.
     *
     * @return string
     */
    public function getName(): string;
}
