<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
// use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function store(Request $request){

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|string|max:100',
            'password' => 'required|min:8', 
        ]);


        $validated['password'] = Hash::make($validated['password']);
        $user = User::create($validated); 
        return response()->json([ 'message' => 'User created successfully.', 'data' => $user ], 201);
    }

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

    public function logout()
    {
        Auth::logout();

        return response()->json([
            'message'=>'Successfully logged out'
        ]);
    }

     public function me()
    {
        return "test";
        return response()->json(Auth::user());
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
