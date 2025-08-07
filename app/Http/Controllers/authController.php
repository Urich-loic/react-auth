<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class authController extends Controller
{
    //

    public function Login(Request $request)
    {

        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response([
                'message' => 'provided credential are wrong',
            ]);
        }

        $token = $user->createToken($user->name);


        return response([
            'message' => 'Logged in successful',
            'token' => $token->plainTextToken,
            'user'=>$user
        ]);
    }




    public function Register(Request $request)
    {

        $newUserr = $request->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email);

        if (!$user) {
            $user = User::create($newUserr);

            $token = $user->createToken($request->name);

            return response([
                'message' => 'User created successfully',
                'token' => $token->plainTextToken
            ]);
        }else{
            return response([
                'message' => 'User existe login please',
            ]);
        }
    }



     public function Logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return response([
            'message'=>'Logout successful'
        ]);
    }

}
