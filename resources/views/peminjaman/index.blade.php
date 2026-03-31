<h2>Data Peminjaman Buku</h2>

<table border="1" cellpadding="10">

<tr>
<th>No</th>
<th>Nama Peminjam</th>
<th>Judul Buku</th>
<th>Tanggal Pinjam</th>
</tr>

@foreach($peminjaman as $p)

<tr>

<td>{{ $loop->iteration }}</td>
<td>{{ $p->nama }}</td>
<td>{{ $p->judul }}</td>
<td>{{ $p->tanggal_pinjam }}</td>

</tr>

@endforeach

</table>

<br>

<a href="/admin">Kembali</a>