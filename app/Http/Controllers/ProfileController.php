<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return $request->user()->load('profile');
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'phone' => 'sometimes|nullable|string',
            'department' => 'sometimes|string',
            'year' => 'sometimes|integer|min:1|max:6',
            'profile_picture' => 'sometimes|nullable|string',
            'current_password' => 'required_with:password|string',
            'password' => 'sometimes|string|min:6|confirmed',
        ]);

        if (isset($data['password'])) {
            if (! Hash::check($data['current_password'], $user->password)) {
                return response()->json(['message' => 'Your current password is incorrect.'], 422);
            }
            $user->password = Hash::make($data['password']);
        }

        $user->fill(collect($data)->only(['name'])->toArray())->save();
        $user->profile()->updateOrCreate(['user_id' => $user->id], collect($data)->only([
            'phone', 'department', 'year', 'profile_picture',
        ])->toArray());

        return $user->fresh('profile');
    }
}