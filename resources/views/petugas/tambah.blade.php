<h2>Tambah Petugas</h2>

<form method="POST" action="/petugas/store">

@csrf

Nama
<br>
<input type="text" name="nama">
<br><br>

Email
<br>
<input type="email" name="email">
<br><br>

Password
<br>
<input type="text" name="password">
<br><br>

<button type="submit">Simpan</button>

</form>

<br>

<a href="/petugas">Kembali</a>