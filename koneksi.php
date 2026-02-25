<?php

$server ="localhost";
$user = "root";
$password ="";
$database ="penjualan_fadli";

$db = mysqli_connect($server, $user, $password, $database);

if (!$db) {
    die("Gagal terhubung dengan databse :".mysqli_connect_eror());
}

?>