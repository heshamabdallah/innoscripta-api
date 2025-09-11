<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserNewsPreferencesRequest;

class UserNewsPreferencesController extends Controller
{
    /**
     * Process user news preferences.
     *
     * @param  \App\Http\Requests\UserNewsPreferencesRequest $request
     * @return \Illuminate\Http\Response|array
     */
    public function __invoke(UserNewsPreferencesRequest $request): array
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
