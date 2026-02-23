<?php
 include "../koneksi.php";

 if(isset($_POST['submit'])){
     $kode = $_POST['kode_brg'];
     $nama= $_POST['nama_brg'];
     $merk = $_POST['merk'];
     $harga = $_POST['harga'];
     $jumlah = $_POST['jumlah'];
 }

     $sql =" UPDATE barang SET nama_brg='$nama',
      merk='$merk', harga='$harga', jumlah='$jumlah'
      WHERE kode_brg='$kode'";

      $query = mysqli_query($db, $sql);
     
    if($query) {
        echo "<script>alert('Data berhasil disimpann');</script>";
        header("Location: data-barang.php");
    } else {
      echo "<script>alert('Data gagal disimpan');</script>";
      header("Location: form-edit-barang.php");
    }
 ?>