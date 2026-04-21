<h2>Data Makanan</h2>

<a href="/makanan/create">Tambah Data</a>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Deskripsi</th>
    <th>Aksi</th>
</tr>

@php $no = 1; @endphp
@foreach($data as $d)
<tr>
    <td>{{ $no++ }}</td>
    <td>{{ $d->nama_makanan }}</td>
    <td>{{ $d->harga }}</td>
    <td>{{ $d->stok }}</td>
    <td>{{ $d->deskripsi }}</td>
    <td>
        <a href="/makanan/{{ $d->id }}/edit">Edit</a>

        <form action="/makanan/{{ $d->id }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">Hapus</button>
        </form>
    </td>
</tr>
@endforeach

</table>