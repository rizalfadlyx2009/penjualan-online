<?php
include "../koneksi.php";

 if(isset($_POST['submit'])) {
     $kodetrx = $_POST['kode_transaksi'];
     $kodebrg= $_POST['kode_brg'];
     $nama = $_POST['nama_brg'];
     $harga = $_POST['harga'];
     $jumlah = $_POST['jumlah'];
     $total = $_POST['total_hrg'];
     $tanggal = $_POST['tanggal'];
 }
      $sql ="INSERT INTO transaksi (kode_transaksi, kode_brg, nama_barang, harga, jumlah, total_bayar, tanggal) VALUES  ('$kodetrx', '$kodebrg', '$nama', '$harga', '$jumlah', '$total', '$tanggal')";
      $result= mysqli_query($db, $sql);

     if($result) {
        echo "<script>alert('Data berhasil disimpann');</script>";
        header("Location: data-transaski.php");
    } else {
      echo "<script>alert('Data gagal disimpan');</script>";
      header("Location: tambah-transaksi.php");
    }
 
 ?>