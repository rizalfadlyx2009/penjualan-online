<?php
include '../koneksi.php';
if(isset($_GET['kode_transaksi'])) {
    $kode_transaksi = $_GET['kode_transaksi'];
    $sql = "SELECT * FROM transaksi WHERE kode_transaksi=$kode_transaksi";
    $query = mysqli_query($db, $sql);
    $transaksi = mysqli_fetch_assoc($query);

    $sql2 = "SELECT * FROM barang";
    $results = mysqli_query($db, $sql2);
   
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
    <h1>Edit Transaksi</h1>
    <form action="proses-edit-transaksi.php" method="POST">
        <fieldset>
        <br>
        Kode Transaksi: <input type="text" name="kode_transaksi" value="<?php echo $transaksi['kode_transaksi']; ?>" readonly><br>
        <br>
        Kode Barang:
        <select name="kode_brg" id="kode_brg">
            <?php
            while ($barang = mysqli_fetch_array($results)) {
                $status =($barang['kode_brg'] == $transaksi['kode_brg']) ? 'selected' : '';
                echo "<option value='" . $barang['kode_brg']
                 . "' data-nama='" . $barang['nama_brg']
                 . "' data-harga='" . $barang['harga'] . "' " . $status . ">" 
                 . $barang['kode_brg'] . " - " . $barang['nama_brg'] . "</option>";
            }
            ?>
           
        </select>  
        <br>
        <br>
        Nama barang: <input type="text" name="nama_brg" id="nama_brg" value="<?php echo $transaksi['nama_brg']; ?>" readonly><br />
        <br>
        Harga Barang: <input type="number" name="harga" id="harga" value="<?php echo $transaksi['harga']; ?>"  readonly><br />
        <br>
        Jumlah: <input type="number" name="jumlah" value="<?php echo $transaksi['jumlah']; ?>"><br />
        <br>
        Total Harga: <input type="number" name="total_bayar" value="<?php echo $transaksi['total_bayar']; ?>"><br />
        <br>
        Tanggal: <input type="date" name="tanggal" value="<?php echo $transaksi['tanggal']; ?>"><br />
        <br>
        <button type="submit" name="submit">Simpan</button>
        </fieldset>
    </form>
</body>
</html>

<script>
    document.querySelector('select').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        document.getElementById('nama_brg').value = selectedOption.dataset.nama;
        document.getElementById('harga').value = selectedOption.dataset.harga;
    })

    document.querySelector('input[name="jumlah"]').addEventListener('change', function() {
        const harga = document.getElementById('harga').value;
        const jumlah = this.value;
        const total_harga = harga * jumlah;
        document.querySelector('input[name="total_bayar"]').value = total_harga;
})
</script>