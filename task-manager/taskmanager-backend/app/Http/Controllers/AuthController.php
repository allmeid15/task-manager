<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
        public function login(Request $request) 
        {
            $request -> validate([
                'email' => 'required|email',
                'password' => 'required|string',
            ]);

            $user = User::where('email' , $request->string('email')) -> first();

            if(!$user || !Hash::check($request->input('password'), $user->password)) {
                throw ValidationException::withMessages([
                    'email' => 'Provided credentials are incorrect.'
                ]);
            }

            $accessToken = $user->createToken('web')->accessToken;

            return response() ->json(
                [
                    'user' => $user, 
                    'access_token' => $accessToken
                ]);
        }

        public function register(Request $request) 
        {   
            $request -> validate([
                'name' =>'required|string|max:255|min:3',
                'email' => 'required|email',
                'password' => 'required|string|min:8|confirmed'
            ]);

            $user = User::create([
                'name' => $request -> string('name'),
                'email' => $request -> string('email'),
                'password' => Hash::make($request -> string('password'))
            ]);

            $accessToken = $user -> createToken('web')-> accessToken;

            return response()->json(
                [
                    'user' => $user,
                    'access_token' => $accessToken
                ], 201); 
        }

        public function logout(Request $request)
        {
            $token = $request -> user() -> token();
            $token -> revoke();
            return response()->json(['message' => 'Successfully logged out']);
        }
}
