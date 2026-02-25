<?php
include("../koneksi.php");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Data Transaksi</h1>
    <nav>
        <ul>
            <li><a href="../index.php">kembali</a></li>
            <li><a href="tambah-transaksi.php"> [+] Tambah Transaksi</a></li>
</ul>
</nav>
    <br>
<table border="1">
    <thead>
        <tr>
            <th>Kode Transaksi</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Total Harga</th>
            <th>tanggal</th>
            <th>Tindakan</th>
</tr>
</thead>
<tbody>
    <?php
    $sql = "SELECT * FROM  transaksi";
    $query = mysqli_query($db, $sql);



while($transaksi =mysqli_fetch_array($query)) {
    echo "<tr>";
    echo "<td>".$transaksi['kode_transaksi']."</td>";
    echo "<td>".$transaksi['kode_brg']."</td>";
    echo "<td>".$transaksi['nama_barang']."</td>";
    echo "<td>".$transaksi['harga']."</td>";
    echo "<td>".$transaksi['jumlah']."</td>";
    echo "<td>".$transaksi['total_bayar']."</td>";
    echo "<td>".$transaksi['tanggal']."</td>";

    echo "<td>";
    echo "<a href='form-edit-transaksi.php?kode_transaksi=".$transaksi['kode_transaksi']."'>Edit</a> |";
    echo "<a href='hapus-transaksi.php?kode_transaksi=".$transaksi['kode_transaksi']."'>Hapus</a>";
    echo "</td>";
    echo "</tr>";
}

?>
</tbody>
</table>
<p>Total: <?php echo mysqli_num_rows($query)?></p>
</body>
</html>