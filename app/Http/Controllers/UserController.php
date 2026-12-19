<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Auth;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class UserController extends Controller
{
    //display users
   public function index(){
        $users=User::with('role')->latest()->get();
        return view('users.index',compact('users'));
   }

   public function edit($id){
     $user=User::findOrFail($id);
     $role=Role::all();
     return view('users.edit',compact('user','role'));
   }

   public function update( Request $request, $id){
      
   }



   //display create user form
   public function create(){
     $roles=Role::all();
     //Role::orderBy('name')->get();
     return view('users.create',compact('roles'));
   }
   
   public function store(Request $request){

   // Validate form data.
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
        ]);

         // Hash password before saving.
        $validated['password']= Hash::make($validated['password']);

        //Create user
        User::create($validated);

        return Redirect()
        ->route('users.index')
        ->with('success','User created successfully');

   }


}
