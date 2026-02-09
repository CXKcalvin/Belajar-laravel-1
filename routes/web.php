<?php

use App\Http\Controllers\HalamanController;
use Illuminate\Support\Facades\Route;


route::get('/', [HalamanController::class,'index'])-> name('home');
route::get('/formulir', [HalamanController::class,'formulir'])-> name('formulir');
route::post('/formulir/tambah', [HalamanController::class,'formulir_tambah'])-> name('formulir_tambah');