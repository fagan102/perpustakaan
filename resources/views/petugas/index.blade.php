<h2>Kelola Petugas</h2>

<a href="/petugas/tambah">Tambah Petugas</a>

<br><br>

<table border="1" cellpadding="10">

<tr>
<th>No</th>
<th>Nama</th>
<th>Email</th>
<th>Aksi</th>
</tr>

@foreach($petugas as $p)

<tr>

<td>{{ $loop->iteration }}</td>
<td>{{ $p->nama }}</td>
<td>{{ $p->email }}</td>

<td>

<a href="/petugas/hapus/{{ $p->id }}">Hapus</a>

</td>

</tr>

@endforeach

</table>

<br>

<a href="/admin">Kembali</a>