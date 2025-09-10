<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Response;

class RegisterController extends Controller
{
    /**
     * Process user register.
     *
     * @param  \App\Http\Requests\RegisterRequest $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(RegisterRequest $request): Response
    {
        /** @var \App\Models\User $user */

        $user = User::create([
            ...$request->validated(),
        ]);

        return response([
            'token' => $user->createToken('default')->plainTextToken,
        ], 201);
    }
}
