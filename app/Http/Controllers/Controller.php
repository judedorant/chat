<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
// use Laravel\Mcp\Request;
use Hash;
use App\Models\User;
use Illuminate\Http\Request;



abstract class Controller
{
    //
    public function login(Request $request){
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required' 
        ]);

        if(!$token = Auth::attempt($credentials)){
            return response()->json(
                [
                    'success' => false,
                    'errors' => true,
                    'message'=> 'Invalid credentials'
                ]
            ,401);

            //  return response()->json([
            //     'success' => false,
            //     'ous' => "test",
            //     'users' => $user,
            //     'announcements' => "announcesment",
            //     'errors' => true
            // ], 200);
        }

         return $this->respondWithToken($token);

    }
    public function me()
    {
        return response()->json(Auth::user());
    }

    public function logout()
    {
        Auth::logout();

        return response()->json([
            'message'=>'Successfully logged out'
        ]);
    }

    public function refresh()
    {
        return $this->respondWithToken(Auth::refresh());
    }

    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token'=>$token,
            'token_type'=>'Bearer',
            'expires_in'=>auth()->factory()->getTTL()*60,
            'user'=> Auth::user()
        ]);
    }

    
}
