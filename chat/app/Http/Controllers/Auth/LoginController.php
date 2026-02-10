<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Responses\Auth\AuthSuccessResponse;
use App\Http\Responses\Auth\AuthErrorResponse;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

class LoginController extends Controller
{
    public function login(LoginRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return AuthErrorResponse::send('Email not registered', null, 404);
        }

        if (!Hash::check($request->password, $user->password)) {
            return AuthErrorResponse::send('Invalid password', null, 401);
        }

        if (!$user->is_verified) {
            if (!$request->otp) {
                return AuthErrorResponse::send('Please provide OTP to verify your email', null, 403);
            }

            if (!$user->otp) {
                return AuthErrorResponse::send('No OTP found. Please register again', null, 400);
            }

            if (Carbon::now()->greaterThan($user->otp_expiry)) {
                return AuthErrorResponse::send('OTP has expired. Please register again', null, 400);
            }

            if ((string)$user->otp !== (string)$request->otp) {
                return AuthErrorResponse::send('Invalid OTP', null, 401);
            }

            $user->update([
                'is_verified' => true,
                'otp' => null,
                'otp_expiry' => null,
            ]);
        } elseif ($request->otp) {
            return AuthErrorResponse::send('Account already verified. Login without OTP', null, 400);
        }

        $token = $this->generateToken();
        $expiry = Carbon::now()->addDays(7);

        $user->update([
            'auth_token' => Hash::make($token),
            'token_expiry' => $expiry,
        ]);

        Mail::raw("You have successfully logged in to your account.", function ($message) use ($user) {
            $message->to($user->email)
                ->subject('Login Notification');
        });

        return AuthSuccessResponse::send([
            'user' => $user,
            'token' => $token,
            'expires_at' => $expiry,
        ], 'Login successful');
    }

    private function generateToken(): string
    {
        return Str::random(64);
    }
}
