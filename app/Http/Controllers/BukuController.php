<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;

class BukuController extends Controller
{

function index(){

if(Session::get('role') != 'admin' && Session::get('role') != 'petugas'){
return "Akses ditolak";
}

$buku = DB::table('buku')->get();

return view('buku.index',compact('buku'));

}


function create(){

if(Session::get('role') != 'admin' && Session::get('role') != 'petugas'){
return "Akses ditolak";
}

return view('buku.tambah');

}


function store(Request $r){

DB::table('buku')->insert([

'judul'=>$r->judul,
'penulis'=>$r->penulis,
'penerbit'=>$r->penerbit,
'tahun'=>$r->tahun,
'stok'=>$r->stok

]);

return redirect('/buku');

}


function edit($id){

if(Session::get('role') != 'admin' && Session::get('role') != 'petugas'){
return "Akses ditolak";
}

$buku = DB::table('buku')->where('id',$id)->first();

return view('buku.edit',compact('buku'));

}


function update(Request $r,$id){

DB::table('buku')->where('id',$id)->update([

'judul'=>$r->judul,
'penulis'=>$r->penulis,
'penerbit'=>$r->penerbit,
'tahun'=>$r->tahun,
'stok'=>$r->stok

]);

return redirect('/buku');

}


function destroy($id){

if(Session::get('role') != 'admin' && Session::get('role') != 'petugas'){
return "Akses ditolak";
}

DB::table('buku')->where('id',$id)->delete();

return redirect('/buku');

}

}