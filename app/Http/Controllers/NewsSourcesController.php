<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserNewsSourceResource;
use App\Models\NewsSource;
use Illuminate\Http\Request;

class NewsSourcesController extends Controller
{
    /**
     * Process user news preferences.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function __invoke(Request $request)
    {
        $perPage = (int) $request->query('per_page', 15);
        $perPage = max(1, min(200, $perPage));

        $sources = NewsSource::simplePaginate($perPage);

        return UserNewsSourceResource::collection($sources);
    }
}
