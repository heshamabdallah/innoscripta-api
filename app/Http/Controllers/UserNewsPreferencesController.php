<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserNewsPreferencesRequest;
use Illuminate\Http\Request;

class UserNewsPreferencesController extends Controller
{
    /**
     * Display user news preferences.
     *
     * @return \Illuminate\Http\Response|array
     */
    public function index(Request $request): array
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        return [
            'author_ids' => $user->news_authors()->pluck('id'),
            'category_ids' => $user->news_categories()->pluck('id'),
            'source_ids' => $user->news_sources()->pluck('id'),
        ];
    }

    /**
     * Store user news preferences.
     *
     * @param  \App\Http\Requests\UserNewsPreferencesRequest $request
     * @return \Illuminate\Http\Response|array
     */
    public function store(UserNewsPreferencesRequest $request): array
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        // Passing an empty array for any field will detach all related
        // records, while omitting a field will leave the existing preferences unchanged.

        if ($request->has('author_ids')) {
            $user->news_authors()
                ->sync($request->validated('author_ids'));
        }

        if ($request->has('category_ids')) {
            $user->news_categories()
                ->sync($request->validated('category_ids'));
        }

        if ($request->has('source_ids')) {
            $user->news_sources()
                ->sync($request->validated('source_ids'));
        }

        return [
            'status' => true,
        ];
    }
}
