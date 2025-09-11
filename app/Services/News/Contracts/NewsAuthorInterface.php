<?php

namespace App\Services\News\Contracts;

interface NewsAuthorInterface
{
    /**
     * Get the name of the article author.
     *
     * @return string
     */
    public function getName(): string;
}
