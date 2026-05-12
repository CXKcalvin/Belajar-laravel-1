<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class LogincController extends Controller
{
    function login(){
        return view('login');
    }

    function submitLogin(Request $request){
        $data = $request->only('email','password');
            if(Auth::attempt($data)){
            return redirect('/dashboard');
            }else{
            // jika data tidak sesuai database
            return Redirect()->back()->with('gagal', 'Login Gagal, pastikan email dan password benar!');
        }
    }
    
    function register(){
        return view('register');
    }

    function dashboard(){
        return view('dashboard');
    }

    function submitRegister(Request $request){
        $cek_user = User::where('email', $request->email)->first();
        if($cek_user){
            // Tolak pendaftaran jika email sudah terdaftar
            return Redirect()->back()->with('gagal', 'Registrasi gagal, email sudah terdaftar!');
        }

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = $request->password;
        $user->save();

        return redirect('/login');
    }
}
