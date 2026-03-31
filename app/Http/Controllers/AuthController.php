<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    // =========================
    // FORM LOGIN
    // =========================
    public function login(){
        return view('login'); // resources/views/login.blade.php
    }

    // =========================
    // FORM REGISTER
    // =========================
    public function register(){
        return view('register'); // resources/views/register.blade.php
    }

    // =========================
    // PROSES REGISTER
    // =========================
    public function store(Request $request){
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        DB::table('users')->insert([
            'name' => $request->nama, // ⬅️ pake name biar ga error
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        return redirect('/login')->with('success','Registrasi berhasil, silakan login');
    }

    // =========================
    // PROSES LOGIN
    // =========================
    public function proses_login(Request $request){
        $user = DB::table('users')
            ->where('email', $request->email)
            ->first();

        if($user && Hash::check($request->password, $user->password)){

            // simpan session
            Session::put('id', $user->id);
            Session::put('name', $user->name);
            Session::put('role', $user->role);

            // redirect berdasarkan role
            if($user->role == 'admin'){
                return redirect('/admin');
            } elseif($user->role == 'petugas'){
                return redirect('/petugas-dashboard');
            } else {
                return redirect('/user');
            }

        } else {
            return back()->with('error','Email atau password salah');
        }
    }

    // =========================
    // LOGOUT
    // =========================
    public function logout(){
        Session::flush();
        return redirect('/login')->with('success','Berhasil logout');
    }
}