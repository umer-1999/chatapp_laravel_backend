<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Responses\Auth\AuthSuccessResponse;
use App\Http\Responses\Auth\AuthErrorResponse;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class ResetPasswordController extends Controller
{
    public function resetPassword(ResetPasswordRequest $request)
    {
        $user = User::where('email', $request->email)
            ->where('reset_token', $request->reset_token)
            ->first();

        if (!$user) {
            return AuthErrorResponse::send('Invalid reset token or email', null, 400);
        }

        if (Carbon::now()->greaterThan($user->reset_token_expiry)) {
            return AuthErrorResponse::send('Reset token has expired', null, 400);
        }

        $user->update([
            'password' => Hash::make($request->password),
            'reset_token' => null,
            'reset_token_expiry' => null,
        ]);

        return AuthSuccessResponse::send([], 'Password reset successful');
    }
}
