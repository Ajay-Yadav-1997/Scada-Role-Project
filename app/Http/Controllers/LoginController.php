<?php

namespace App\Http\Controllers;

use App\Models\User;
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
            //get all loged in user
            $user=Auth::user();

            if($user->hasRole('admin')){
                return Redirect()->route('admin.dashboard');
            }

            if($user->hasRole('inspector')){
                return Redirect()->route('inspector.dashboard');
            }

             if($user->hasRole('operator')){
                return Redirect()->route('operator.dashboard');
            }

            //if userhas no valid role
            Auth::logout();
            $requst->session()->invalidate();
            $requst->session()->regenerateToken();

            return redirect()->route('login')
            ->withErrors(['email'=>'No valid role assigned to this user']);
        }
        
        //Login failed
        return back()->withErrors(
            [
                'email'=>'invalid email or password'
            ]
        )->onlyInput('email');

    }

    public function logout(Request $request){
        //Logout the currently Authenticated user
        Auth::logout();
        //invalidate the current session
        $request->session()->invalidate();
        //regenerate csrf token for security
        $request->session()->regenerateToken();
        //redirect to login page
        return redirect()->route('login')
        ->with('success','Logout successfully');
    }
}
