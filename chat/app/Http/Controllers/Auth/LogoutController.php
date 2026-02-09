<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Responses\Auth\AuthSuccessResponse;
use Illuminate\Http\Request;

class LogoutController extends Controller
{
    public function logout(Request $request)
    {
        $user = $request->user();

        $user->update([
            'auth_token' => null,
            'token_expiry' => null,
        ]);

        return AuthSuccessResponse::send([], 'Logout successful');
    }
}
