<?php
include '../koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Tambah barang</h1>
    <form action="proses-tambah-barang.php" method ="post">
        <fieldset>
        <br>
        Kode barang: <input type="text" name="kode_brg"><br />
        <br>
        Nama barang: <input type="text" name="nama_brg"><br />
        <br>
        Merk: <input type="text" name="merk"><br />
        <br>
        Harga Barang: <input type="number" name="harga"><br />
        <br>
        Jumlah Persediaan: <input type="number" name="jumlah"><br />
        <br>

        <button type="submit" name="submit">Simpan</button>
    </fieldset>
    </form>
</body>
</html>