<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AuthUserRequest;
class UserController extends Controller
{
    //
    public function showLoginForm(){
        return view('login');
    }
    public function login(AuthUserRequest $request){
        $credentials=$request->validated() ;
        if(auth()->attempt($credentials)){
            return to_route('dashboard');
        }
        return back()->withErrors(['email'=>'The provided credentials do not match our records']);
    }

    public function logout(){
        auth()->logout();
        return to_route('login');
    }
}
