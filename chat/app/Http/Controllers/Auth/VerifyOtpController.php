<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\VerifyOtpRequest;
use App\Http\Responses\Auth\AuthSuccessResponse;
use App\Http\Responses\Auth\AuthErrorResponse;
use App\Models\User;
use Carbon\Carbon;

class VerifyOtpController extends Controller
{
    public function verifyOtp(VerifyOtpRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user->otp) {
            return AuthErrorResponse::send('No OTP found for this email', null, 400);
        }

        if (Carbon::now()->greaterThan($user->otp_expiry)) {
            return AuthErrorResponse::send('OTP has expired', null, 400);
        }

        if ($user->otp != $request->otp) {
            return AuthErrorResponse::send('Invalid OTP', null, 400);
        }

        $user->update([
            'is_verified' => true,
            'otp' => null,
            'otp_expiry' => null,
        ]);

        return AuthSuccessResponse::send(['user' => $user], 'Email verified successfully');
    }
}
