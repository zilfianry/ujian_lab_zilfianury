<?php
$host = "localhost";
$user = "root"; // Default XAMPP
$pass = "";     // Default XAMPP kosong
$db   = "db_ujianlabor_zilfianury_231000457401029";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>