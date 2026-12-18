<?php
// Nama : Muhammad Alfa Risqi
// NIM  : 252520014
// Kelas : TI.B
include "koneksi.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_tambah.php");
    exit;
}
$nim = trim($_POST["nim"]);
$nama = trim($_POST["nama"]);
$jurusan = trim($_POST["jurusan"]);
$angkatan = (int) $_POST["angkatan"];
$email = trim($_POST["email"]);
$tanggal_lahir = trim($_POST["tanggal_lahir"]);

if ($nim == "" || $nama == "" || $jurusan == "" || $angkatan == 0 || $email == "" || $tanggal_lahir == "") {
    die("Semua kolom wajib diisi. <a href='form_tambah.php'>Kembali</a>");
}
if (!ctype_digit($nim)) {
    die("NIM hanya boleh berisi angka. <a href='form_tambah.php'>Kembali</a>");
}
$sql = "INSERT INTO mahasiswa (nim, nama, jurusan, angkatan, email, tanggal_lahir)
         VALUES (?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param(
    $stmt,
    "sssiss",
    $nim,
    $nama,
    $jurusan,
    $angkatan,
    $email,
    $tanggal_lahir
);
try {
    mysqli_stmt_execute($stmt);
    header("Location: tampil.php?status=simpan");
    exit;
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) {
        echo "NIM sudah terdaftar.";
    } else {
        echo "Gagal menyimpan data.";
    }
    echo " <a href='form_tambah.php'>Kembali</a>";
}
?>