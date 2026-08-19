<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
   public function register(Request $request){
    $request->validate([
        'name' => 'required|string|min:2|max:50',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8|max:50|confirmed',
        ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => $request->password,
        ]);

    $token = $user->createToken('auth_token')->plainTextToken;
     return response()->json([
        'access_token' => $token,
        'user' => new UserResource($user),
        ]);
    }

    public function login(Request $request){
        $request->validate([
            'email' => 'required | email',
            'password' => 'required'
        ]);

       $loggedIn = Auth::attempt([
            'email' => $request->email,
            'password' => $request->password,
        ]);

        if (! $loggedIn) {
            return response()->json([
            'Error message' => 'Invalid credentials',
            ], 401);
            
        }else{
            $user = User::where(
                'email', $request->email,
            )->first();

            $token = $user->createToken('auth_token')->plainTextToken;
                return response()->json([
                'access_token' => $token,
                'user' => new UserResource($user),
            ]);
        }

        
        
    }
}
