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

function submitLogin(Request $request)
{
    // 1. Validasi input terlebih dahulu (Sangat disarankan demi keamanan)
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $data = $request->only('email', 'password');

    // 2. Proses Otentikasi
    if (Auth::attempt($data)) {
        // Regenerasi session untuk mencegah serangan Session Fixation
        $request->session()->regenerate();

        // REDIRECT ke route dashboard, bukan return view
        return redirect()->intended('dashboard');
    }

    // 3. Jika login gagal, kembalikan ke halaman login dengan pesan error
    return back()->withErrors([
        'email' => 'Email atau password yang Anda masukkan salah.',
    ])->onlyInput('email'); // Mempertahankan input email agar user tidak perlu ketik ulang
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
