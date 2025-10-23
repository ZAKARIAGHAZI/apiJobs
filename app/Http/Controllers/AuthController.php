<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request){
        $validate = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'message' => "user register successfully",
            "user" => $user
        ],201);
    }

    public function login(Request $request){
        $validated = $request->validate([
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8',
        ]);

        if(!Auth::attempt($request->only('email','password'))){
            return response()->json([
                'message' => "invalid email or password"
            ],401);
        }
        $user = User::where('email',$request->email)->firstOrFail();
        $token = $user->createToken("auth-token")->plainTextToken;

        return response()->json([
            'message'=> 'login successfully',
            'user'=> $user,
            'token'=> $token
        ],201);
    }



    public function logout(Request $request){

        
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully',
        ], 200);
    }
}
