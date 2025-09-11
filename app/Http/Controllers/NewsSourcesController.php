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
        return NewsSource::simplePaginate();
    }
}
