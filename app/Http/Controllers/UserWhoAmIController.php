<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserWhoAmIResource;
use Illuminate\Http\Request;

class UserWhoAmIController extends Controller
{
    /**
     * Process user register.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response|array
     */
    public function __invoke(Request $request): array
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        return [
            'user' => new UserWhoAmIResource($user),
        ];
    }
}
