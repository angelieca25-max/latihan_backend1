<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "latihan_backend";

$conn = mysqli_connect("localhost","root","","latihan_backend");

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>
