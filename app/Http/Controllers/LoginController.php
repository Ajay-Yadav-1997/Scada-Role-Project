<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class LoginController extends Controller
{
    //show login
    public function showLogin(){
        return view('auth.login');
    }

    public function Login(Request $requst){
        //validate input
        $credential=$requst->validate(
            [
                'email'=>'required|email',
                'password'=>'required'
            ]
        );

        //check email and password
        if(Auth::attempt($credential)){
            //Regenerate session for security
            $requst->session()->regenerate();

            return Redirect()->intended('/users');
        }
        
        //Login failed
        return back()->withErrors(
            [
                'email'=>'invalid email or password'
            ]
        )->onlyInput('email');

    }
}
