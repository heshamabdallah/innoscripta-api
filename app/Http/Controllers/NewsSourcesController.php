<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserNewsSourceResource;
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
        $sources = NewsSource::simplePaginate();

        return UserNewsSourceResource::collection($sources);
    }
}
