<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Process user login.
     *
     * @param  \App\Http\Requests\LoginRequest $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(LoginRequest $request): Response
    {
        /** @var \App\Models\User $user */

        $user = User::where('email', $request->validated('email'))
            ->first();

        // We need to throttle login attempts.

        if (! $user || ! Hash::check($request->validated('password'), $user->password)) {
            throw ValidationException::withMessages([
                'email_or_password' => 'The provided email or password is incorrect.',
            ]);
        }

        return response([
            'token' => $user->createToken('default')->plainTextToken,
        ], 201);
    }
}
