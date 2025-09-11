<?php

namespace App\Services\News\Providers\NewsApiOrg\Adapters;

use App\Services\News\Contracts\NewsAuthorInterface;

class AuthorAdapter implements NewsAuthorInterface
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
     * Get the name of the article author.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->data['name'];
    }
}
