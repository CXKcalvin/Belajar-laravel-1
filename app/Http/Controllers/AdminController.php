<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    //Menampilkan halaman dashboard admin Dan Data Buku Tamu
    function dashboard(){
        $buku_tamu = Tamu::orderBy('id', 'desc')->get();
        return view('dashboard', compact('buku_tamu'));
    }

    // Menghapus Data Buku Tamu Berdasarkan Id
    function buku_tamu_delete($id){
        Tamu::find($id)->delete();
        return redirect()->back();
    }

    // Menambahkan Data Buku Tamu
    function buku_tamu_tambah(Request $request){
        $tamu = new Tamu();
        $tamu -> nama_lengkap = $request -> nama_lengkap;
        $tamu -> jenis_instansi = $request -> jenis_instansi;
        $tamu -> nama_instansi = $request -> nama_instansi;
        $tamu -> email = $request -> email;
        $tamu -> no_telepon = $request -> no_telepon;
        $tamu -> keperluan = $request -> keperluan;
        $tamu -> save();
        
        return redirect()->back();
    }

    // Menampilkan Halaman Edit
    function buku_tamu_edit($id){
        $tamu = Tamu::find($id);
        return view('formulir_edit', compact('tamu'));
    }

    // Memproses Update Buku Tamu
    function buku_tamu_update(Request $request, $id){
        $tamu = Tamu::find($id);
        $tamu -> nama_lengkap = $request -> nama_lengkap;
        $tamu -> jenis_instansi = $request -> jenis_instansi;
        $tamu -> nama_instansi = $request -> nama_instansi;
        $tamu -> email = $request -> email;
        $tamu -> no_telepon = $request -> no_telepon;
        $tamu -> keperluan = $request -> keperluan;
        $tamu -> update();
        
        return redirect('/dashboard');
    }
}