<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Responses\Auth\AuthErrorResponse;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class CustomAuthTokenMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return AuthErrorResponse::send('Unauthorized - Token missing', null, 401);
        }

        $user = User::whereNotNull('auth_token')
            ->whereNotNull('token_expiry')
            ->get()
            ->first(function ($user) use ($token) {
                return Hash::check($token, $user->auth_token);
            });

        if (!$user) {
            return AuthErrorResponse::send('Unauthorized - Invalid token', null, 401);
        }

        if (Carbon::now()->greaterThan($user->token_expiry)) {
            return AuthErrorResponse::send('Unauthorized - Token expired', null, 401);
        }

        $request->setUserResolver(function () use ($user) {
            return $user;
        });

        return $next($request);
    }
}
