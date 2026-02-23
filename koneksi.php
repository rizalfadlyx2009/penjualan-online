<?php

$server ="localhost";
$user = "root";
$password ="";
$database ="penjualan_online";

$db = mysqli_connect($server, $user, $password, $database);

if (!$db) {
    die("Gagal terhubung dengan databse :".mysqli_connect_eror());
}

?>