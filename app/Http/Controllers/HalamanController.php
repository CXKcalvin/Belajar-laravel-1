<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use Illuminate\Http\Request;

class HalamanController extends Controller
{
    //Entah Ini Fungsinya Apa
    function index(){
        return view('Home');
    }
    function formulir(){
        return view("formulir");
    }
    function formulir_tambah(Request $request){
        $tamu = new Tamu();
        $tamu -> nama_lengkap = $request -> nama_lengkap;
        $tamu -> jenis_instansi = $request -> jenis_instansi;
        $tamu -> nama_instansi = $request -> nama_instansi;
        $tamu -> email = $request -> email;
        $tamu -> no_telepon = $request -> no_telepon;
        $tamu -> keperluan = $request -> keperluan;
        $tamu -> save();
        
        return redirect()->route('formulir_berhasil');
    }
    function formulir_berhasil(){
        return view('formulir_berhasil');
    }
}
