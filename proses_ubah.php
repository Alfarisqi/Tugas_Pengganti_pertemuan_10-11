<?php
// Nama : Muhammad Alfa Risqi
// NIM  : 252520014
// Kelas : TI.B
include "koneksi.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: tampil.php");
    exit;
}
$id = (int) $_POST["id"];
$nim = trim($_POST["nim"]);
$nama = trim($_POST["nama"]);
$jurusan = trim($_POST["jurusan"]);
$angkatan = (int) $_POST["angkatan"];
$email = trim($_POST["email"]);
$tanggal_lahir = trim($_POST["tanggal_lahir"]);

$kembali = "<a href='form_ubah.php?id=$id'>Kembali</a>";

if ($nim == "" || $nama == "" || $jurusan == "" || $angkatan == 0 || $email == "" || $tanggal_lahir == "") {
    die("Semua kolom wajib diisi. $kembali");
}
if (!ctype_digit($nim)) {
    die("NIM hanya boleh berisi angka. $kembali");
}

$sql = "UPDATE mahasiswa SET nim = ?, nama = ?, jurusan = ?, angkatan = ?, email = ?, tanggal_lahir = ?
         WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param(
    $stmt,
    "sssissi",
    $nim,
    $nama,
    $jurusan,
    $angkatan,
    $email,
    $tanggal_lahir,
    $id
);
try {
    mysqli_stmt_execute($stmt);
    if (mysqli_stmt_affected_rows($stmt) == 0) {
        echo "Tidak ada perubahan data. $kembali";
    } else {
        header("Location: tampil.php?status=ubah");
        exit;
    }
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) {
        echo "NIM sudah terterdaftar.";
    } else {
        echo "Gagal mengubah data.";
    }
    echo " $kembali";
}
?>