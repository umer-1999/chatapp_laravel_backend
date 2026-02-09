<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\UpdateProfileRequest;
use App\Http\Responses\Auth\AuthSuccessResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function getProfile(Request $request)
    {
        return AuthSuccessResponse::send(['user' => $request->user()], 'Profile retrieved successfully');
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        $user = $request->user();
        $data = [];

        if ($request->has('name')) {
            $data['name'] = $request->name;
        }

        if ($request->has('email')) {
            $data['email'] = $request->email;
        }

        if ($request->has('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return AuthSuccessResponse::send(['user' => $user], 'Profile updated successfully');
    }
}
