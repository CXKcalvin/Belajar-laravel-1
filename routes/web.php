<?php

use App\Http\Controllers\HalamanController;
use App\Http\Controllers\LogincController;
use Illuminate\Support\Facades\Route;

route::get('/',[HalamanController::class, 'index'])->name('home');
route::get('/tentang',[HalamanController::class, 'tentang'])->name('tentang');


route::get('/', [HalamanController::class,'index'])-> name('home');
route::get('/formulir', [HalamanController::class,'formulir'])-> name('formulir');
route::post('/formulir/tambah', [HalamanController::class,'formulir_tambah'])-> name('formulir_tambah');
route::get('/formulir/berhasil', [HalamanController::class,'formulir_berhasil'])-> name('formulir_berhasil');

route::get('/login',[LogincController::class, 'login'])->name('login');
route::post('/login/submit',[LogincController::class, 'submitLogin'])->name('login.submit');

route::get('/register',[LogincController::class, 'register'])->name('register');
route::post('/register/submit',[LogincController::class, 'submitRegister'])->name('register.submit');