<?php

namespace App\Http\Controllers;

use App\Models\NewsSource;

class NewsSourcesController extends Controller
{
    /**
     * Process user news preferences.
     *
     * @return \Illuminate\Contracts\Pagination\Paginator
     */
    public function __invoke()
    {
        // TODO: add resource for response transformation

        return NewsSource::simplePaginate();
    }
}
