<!DOCTYPE html>
<html>
<head>
    <title>Edit Makanan</title>
</head>
<body>

<h2>Edit Data Makanan</h2>

<a href="/makanan">Kembali</a>

<form action="/makanan/{{ $data->id }}" method="POST">
    @csrf
    @method('PUT')

    <p>
        Nama Makanan:<br>
        <input type="text" name="nama_makanan" value="{{ $data->nama_makanan }}">
    </p>

    <p>
        Harga:<br>
        <input type="number" name="harga" value="{{ $data->harga }}">
    </p>

    <p>
        Stok:<br>
        <input type="number" name="stok" value="{{ $data->stok }}">
    </p>

    <p>
        Deskripsi:<br>
        <textarea name="deskripsi">{{ $data->deskripsi }}</textarea>
    </p>

    <button type="submit">Update</button>
</form>

</body>
</html>