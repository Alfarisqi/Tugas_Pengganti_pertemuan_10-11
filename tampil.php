<?php
// Nama : Muhammad Alfa Risqi
// NIM  : 252520014
// Kelas : TI.B
include "koneksi.php";

$cari = isset($_GET["cari"]) ? trim($_GET["cari"]) : "";

if ($cari != "") {
    $query = "SELECT * FROM mahasiswa WHERE nama LIKE ? ORDER BY nim ASC";
    $stmt = mysqli_prepare($koneksi, $query);
    $like = "%" . $cari . "%";
    mysqli_stmt_bind_param($stmt, "s", $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $query = "SELECT * FROM mahasiswa ORDER BY nim ASC";
    $result = mysqli_query($koneksi, $query);
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Data Mahasiswa</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 6px;
        }

        th {
            background: #ddd;
        }

        .btn-edit {
            display: inline-block;
            background: #28a745;
            color: #fff;
            padding: 4px 12px;
            border-radius: 4px;
            text-decoration: none;
        }

        .btn-edit:hover {
            background: #1e7e34;
        }
    </style>
</head>

<body>
    <h2>Daftar Mahasiswa</h2>
    <?php
    if (isset($_GET["status"])) {
        if ($_GET["status"] == "simpan") {
            echo "<p>Data berhasil disimpan.</p>";
        } elseif ($_GET["status"] == "ubah") {
            echo "<p>Data berhasil diubah.</p>";
        } elseif ($_GET["status"] == "tetap") {
            echo "<p>Tidak ada perubahan data.</p>";
        }
    }
    ?>
    <form method="get" action="tampil.php">
        <input type="text" name="cari" placeholder="Cari nama..." value="<?php echo htmlspecialchars($cari); ?>">
        <button type="submit">Cari</button>
        <a href="tampil.php">Reset</a>
    </form>
    <br>
    <table>
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Angkatan</th>
            <th>Email</th>
            <th>Tanggal Lahir</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . htmlspecialchars($row["nim"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["nama"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["jurusan"]) . "</td>";
            echo "<td>" . $row["angkatan"] . "</td>";
            echo "<td>" . htmlspecialchars($row["email"] ?? "") . "</td>";
            echo "<td>" . htmlspecialchars($row["tanggal_lahir"] ?? "") . "</td>";
            echo "<td><a class='btn-edit' href='form_ubah.php?id=" . $row["id"] . "'>Edit</a></td>";
            echo "</tr>";
        }
        ?>
    </table>
    <p>Total: <?php echo mysqli_num_rows($result); ?> mahasiswa</p>
    <p><a href="form_tambah.php">Tambah data</a></p>
</body>

</html>