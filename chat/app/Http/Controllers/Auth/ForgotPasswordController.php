<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Responses\Auth\AuthSuccessResponse;
use App\Http\Responses\Auth\AuthErrorResponse;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ForgotPasswordController extends Controller
{
    public function forgotPassword(ForgotPasswordRequest $request)
    {
        try {
            $user = User::where('email', $request->email)->first();

            $resetToken = $this->generateResetToken();
            $expiry = Carbon::now()->addHour();

            $user->update([
                'reset_token' => $resetToken,
                'reset_token_expiry' => $expiry,
            ]);

            Mail::raw("Your password reset token is: {$resetToken}\n\nThis token will expire in 1 hour.", function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Password Reset Request');
            });

            return AuthSuccessResponse::send([], 'Password reset email sent successfully');
        } catch (\Exception $e) {
            return AuthErrorResponse::send('Failed to process request', null, 500);
        }
    }

    private function generateResetToken(): string
    {
        return Str::random(64);
    }
}
