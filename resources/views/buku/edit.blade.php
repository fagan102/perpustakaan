<h2>Edit Buku</h2>

<form action="/buku/{{ $buku->id }}" method="POST">

@csrf
@method('PUT')

Judul
<br>
<input type="text" name="judul" value="{{ $buku->judul }}">
<br><br>

Penulis
<br>
<input type="text" name="penulis" value="{{ $buku->penulis }}">
<br><br>

Penerbit
<br>
<input type="text" name="penerbit" value="{{ $buku->penerbit }}">
<br><br>

Tahun
<br>
<input type="number" name="tahun" value="{{ $buku->tahun }}">
<br><br>

Stok
<br>
<input type="number" name="stok" value="{{ $buku->stok }}">
<br><br>

<button type="submit">Update</button>

</form>

<br>

<a href="/buku">Kembali</a>