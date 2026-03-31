<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;

class PetugasController extends Controller
{

// daftar petugas
function index(){

if(Session::get('role') != 'admin'){
return "Akses ditolak";
}

$petugas = DB::table('users')
->where('role','petugas')
->get();

return view('petugas.index',compact('petugas'));

}


// halaman tambah petugas
function create(){

if(Session::get('role') != 'admin'){
return "Akses ditolak";
}

return view('petugas.tambah');

}

function hapus($id){

if(Session::get('role') != 'admin'){
return "Akses ditolak";
}

DB::table('users')->where('id',$id)->delete();

return redirect('/petugas');

}


// simpan petugas
function store(Request $r){

DB::table('users')->insert([

'nama'=>$r->nama,
'email'=>$r->email,
'password'=>$r->password,
'role'=>'petugas'

]);

return redirect('/petugas');

}

}