<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LogoutController extends Controller
{
    /**
     * Process user logout.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response|array
     */
    public function __invoke(Request $request): array
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        $user->currentAccessToken()
            ->delete();

        return [
            'status' => true,
        ];
    }
}
