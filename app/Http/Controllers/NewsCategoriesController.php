<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserNewsCategoryResource;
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
        $categories = NewsCategory::simplePaginate();

        return UserNewsCategoryResource::collection($categories);
    }
}
