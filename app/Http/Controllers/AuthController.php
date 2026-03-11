<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function registration(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'gender' => ['required', 'string', Rule::in(['male', 'female', 'other'])],
        ]);

        $user = new User();
        $user->email = $data['email'];
        $user->password = Hash::make($data['password']);
        $user->gender = $data['gender'];
        $user->name = $data['email']; // простое заполнение name
        $user->api_token = Str::random(60);
        $user->save();

        return response()->json([
            'id' => $user->id,
            'email' => $user->email,
            'gender' => $user->gender,
            'token' => $user->api_token,
        ], 201);
    }

    public function profile(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'id' => $user->id,
            'email' => $user->email,
            'gender' => $user->gender,
        ]);
    }
}

