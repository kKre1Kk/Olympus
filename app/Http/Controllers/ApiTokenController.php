<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ApiTokenController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $token = $request->user()->createToken('Olympus API')->accessToken;

        return redirect()->route('users.show', $request->user())
            ->with('api_token', $token);
    }

    public function destroy(Request $request, string $token): RedirectResponse
    {
        $request->user()->tokens()->findOrFail($token)->revoke();

        return redirect()->route('users.show', $request->user());
    }
}
