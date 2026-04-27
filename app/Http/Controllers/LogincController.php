<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogincController extends Controller
{
    function login(){
        return view('login');
    }

    function submitLogin(Request $request){
        $data = $request->only('email','password');
            if(Auth::attempt($data)){
            return view('dashboard');
        }
        // jika data tidak sesuai database
        return "Login Gagal";
    }
    
    function register(){
        return view('register');
    }

    function submitRegister(Request $request){
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = $request->password;
        $user->save();

        return redirect('/login');
    }
}
