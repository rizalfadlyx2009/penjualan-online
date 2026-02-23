<?php
include '../koneksi.php';
if (isset($_GET['kode_brg'])) {
    $kode_brg = mysqli_real_escape_string($db, $_GET['kode_brg']);
    $query = "SELECT * FROM barang WHERE kode_brg='$kode_brg'";
    $result = mysqli_query($db, $query);
    if (!$result) {
        die('Query error: ' . mysqli_error($db));
    }
} else {
    // If no kode_brg provided, redirect back to list
    header('Location: data-barang.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Edit Barang</h1>
    <form action="proses-edit-barang.php" method="post">
        <?php
        if (isset($result) && mysqli_num_rows($result) == 1) {
            while ($row = mysqli_fetch_array($result)) {

            
        
        ?>
        <fieldset>
        Kode Barang: <input type="text" name="kode_brg" value="<?php echo $row['kode_brg']; ?>"><br />
        <br>
        Nama Barang: <input type="text" name="nama_brg" value="<?php echo $row['nama_brg']; ?>"> <br />
        <br>
        Merk: <input type="text" name="merk" value="<?php echo $row['merk']; ?>"><br />
        <br>
        Harga Barang: <input type="number" name="harga" value="<?php echo $row['harga']; ?>"><br />
        <br>
        Jumlah Persediaan: <input type="number" name="jumlah" value="<?php echo $row['jumlah']; ?>"><br />
        <br>
        <button type="submit" name="submit">Simpan</button>
        </fieldset>
        <?php
         }
        }
        ?>
    </form>
</body>
</html>