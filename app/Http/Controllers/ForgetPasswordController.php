<?php

namespace App\Http\Controllers;

use App\Http\Requests\ForgotPasswordRequest;
use App\Mail\ForgetMail;
use App\Models\User;
use App\Notifications\InvoicePaid;
use Exception;
use Illuminate\Container\Attributes\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;

class ForgetPasswordController extends Controller
{

    public function ForgottPass(ForgotPasswordRequest $request){

        $request->validate(['email' => 'required|email']);
        $user = User::where('email', $request->email);

        if(!$user){
            return response([
                'message'=>'Invalid email please, make sure you enter a valid email address'
            ]);
        }else{

        }
        $token = rand(10,100000);

        try {

            FacadesDB::table('password_reset_tokens')->insert([
                'email'=>$request->email,
                'token'=>$token,
            ]);

            $user->notify(new InvoicePaid());

            return response([
                'message'=>'Reset token sent to your email',
            ], 200);

        } catch (Exception $exception) {
            return response([
                'message'=>$exception->getMessage(),
            ]);
        }



    }


    public function ResetPass(){

    }
}
