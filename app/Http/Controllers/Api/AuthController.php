<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
// use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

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
}
