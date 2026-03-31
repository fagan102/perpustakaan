<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;

class PeminjamanController extends Controller
{

// halaman pinjam buku (hanya user)
function index(){

if(Session::get('role') != 'user'){
return "Akses ditolak";
}

$buku = DB::table('buku')->get();

return view('pinjam.index',compact('buku'));

}


// proses pinjam buku
function store(Request $r){

if(Session::get('role') != 'user'){
return "Akses ditolak";
}

DB::table('peminjaman')->insert([

'user_id'=>Session::get('id'),
'buku_id'=>$r->buku_id,
'tanggal_pinjam'=>date('Y-m-d')

]);

// stok berkurang
DB::table('buku')
->where('id',$r->buku_id)
->decrement('stok',1);

return redirect('/pinjam');

}


// halaman data peminjaman untuk admin
function data(){

if(Session::get('role') != 'admin' && Session::get('role') != 'petugas'){
return "Akses ditolak";
}

$peminjaman = DB::table('peminjaman')
    ->join('users','users.id','=','peminjaman.user_id')
    ->join('buku','buku.id','=','peminjaman.buku_id')
    ->select('users.name','buku.judul','peminjaman.tanggal_pinjam')
    ->get();

return view('peminjaman.index', compact('peminjaman'));
}

}