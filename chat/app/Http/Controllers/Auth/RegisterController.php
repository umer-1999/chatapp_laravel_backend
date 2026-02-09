<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Responses\Auth\AuthSuccessResponse;
use App\Http\Responses\Auth\AuthErrorResponse;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class RegisterController extends Controller
{
    public function register(RegisterRequest $request)
    {
        try {
            $otp = rand(100000, 999999);
            $otpExpiry = \Carbon\Carbon::now()->addMinutes(10);

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'otp' => $otp,
                'otp_expiry' => $otpExpiry,
                'is_verified' => false,
            ]);

            Mail::raw("Welcome {$user->name}!\n\nYour OTP for email verification is: {$otp}\n\nThis OTP will expire in 10 minutes.", function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Email Verification OTP');
            });

            return AuthSuccessResponse::send(
                ['user' => $user, 'message' => 'OTP sent to your email'],
                'Registration successful. Please verify your email with OTP.',
                201
            );
        } catch (\Exception $e) {
            return AuthErrorResponse::send('Registration failed: ' . $e->getMessage(), null, 500);
        }
    }
}
