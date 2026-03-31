<h2>Data Buku</h2>

<a href="/buku/create">Tambah Buku</a>

<br><br>

<table border="1" cellpadding="10">

<tr>
<th>Judul</th>
<th>Penulis</th>
<th>Penerbit</th>
<th>Tahun</th>
<th>Stok</th>
<th>Aksi</th>
</tr>

@foreach($buku as $b)

<tr>

<td>{{ $b->judul }}</td>
<td>{{ $b->penulis }}</td>
<td>{{ $b->penerbit }}</td>
<td>{{ $b->tahun }}</td>
<td>{{ $b->stok }}</td>

<td>

<a href="/buku/{{ $b->id }}/edit">Edit</a>

<form action="/buku/{{ $b->id }}" method="POST" style="display:inline">
@csrf
@method('DELETE')

<button type="submit">Hapus</button>

</form>

</td>

</tr>

@endforeach

</table>