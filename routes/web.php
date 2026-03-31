<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PetugasController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

// Menampilkan form login
Route::get('/login', [AuthController::class,'login']);

// Proses login
Route::post('/login', [AuthController::class,'proses_login']);

// Logout
Route::get('/logout', [AuthController::class,'logout']);

// Register
Route::get('/register',[AuthController::class,'register']);
Route::post('/register',[AuthController::class,'store']);

// Optional: '/' langsung ke login
Route::get('/', [AuthController::class,'login']);

/*
|--------------------------------------------------------------------------
| DASHBOARD ROLE
|--------------------------------------------------------------------------
*/

Route::get('/admin', function(){
    return view('admin.dashboard');
});

Route::get('/petugas-dashboard', function(){
    return view('petugas.dashboard');
});

Route::get('/user', function(){
    return view('user.dashboard');
});

/*
|--------------------------------------------------------------------------
| FITUR
|--------------------------------------------------------------------------
*/

Route::resource('/buku', BukuController::class);

Route::get('/petugas',[PetugasController::class,'index']);
Route::get('/petugas/tambah',[PetugasController::class,'create']);
Route::post('/petugas/store',[PetugasController::class,'store']);
Route::get('/petugas/hapus/{id}',[PetugasController::class,'hapus']);

Route::get('/pinjam',[PeminjamanController::class,'index']);
Route::post('/pinjam',[PeminjamanController::class,'store']);
Route::get('/peminjaman',[PeminjamanController::class,'data']);