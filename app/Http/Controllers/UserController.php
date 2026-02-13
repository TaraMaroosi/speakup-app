<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function register(Request $request)
    {
        // $request->validate([
        //     'name' => 'required',
        //     'email' => 'required',
        //     'password' => 'required|confirmed',
        // ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        $token = $user->createToken('mytoken')->plainTextToken;

        return response()->json(
            [
                'message' => '',
                'data' => [
                    'user' => $user,
                    'token' => $token,
                ]
            ],
            200
        );
    }

    public function login(Request $request)
    {
        // $request->validate([
        //     'username' => 'required',
        //     'password' => 'required'
        // ]);

        $user = User::where('email', $request->email)->first();
        $password = Hash::check($request->password, $user->password);

        if (!$user || !$password) {
            return response()->json(
                [
                    'message' => 'کلمه عبور یا نام کاربری اشتباه است',
                ],
                404
            );
        }
        $token = $user->createToken('mytoken')->plainTextToken;
        return response()->json(
            [
                'message' => '',
                'data' => [
                    'user' => $user,
                    'token' => $token,
                ]
            ],
            200
        );
    }
}
