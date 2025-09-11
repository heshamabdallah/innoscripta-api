<?php

namespace App\Http\Controllers;

use App\Models\NewsCategory;

class NewsCategoriesController extends Controller
{
    /**
     * Process user news preferences.
     *
     * @return \Illuminate\Contracts\Pagination\Paginator
     */
    public function __invoke()
    {
        // TODO: add resource for response transformation

        return NewsCategory::simplePaginate();
    }
}
