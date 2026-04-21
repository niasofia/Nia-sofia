<!DOCTYPE html>
<html>
<head>
    <title>Tambah Makanan</title>
</head>
<body>

<h2>Tambah Data Makanan</h2>

<a href="/makanan">Kembali</a>

<form action="/makanan" method="POST">
    @csrf

    <p>
        Nama Makanan:<br>
        <input type="text" name="nama_makanan">
    </p>

    <p>
        Harga:<br>
        <input type="number" name="harga">
    </p>

    <p>
        Stok:<br>
        <input type="number" name="stok">
    </p>

    <p>
        Deskripsi:<br>
        <textarea name="deskripsi"></textarea>
    </p>

    <button type="submit">Simpan</button>
</form>

</body>
</html>