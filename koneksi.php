<?php
// Nama : Muhammad Alfa Risqi
// NIM  : 252520014
// Kelas : TI.B
$host = "127.0.0.1";
$user = "root"; //user bawaan xampp
$pass = ""; // password bawaan XAMPP kosong
$db = "db_praktikum";
$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
die("Koneksi gagal: " . mysqli_connect_error());
}
?>