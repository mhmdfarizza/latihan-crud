<?php
include("koneksi.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['Nama'];
    $kelas = $_POST['Kelas'];

    $query = "INSERT INTO siswa (Nama, Kelas) VALUES ('$nama', '$kelas')";
    mysqli_query($koneksi, $query);

    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data</title>
</head>

<body>

    <h2>Tambah Data Siswa</h2>

    <form method="POST">
        <label>NAMA:</label>
        <br>
        <input type="text" name="Nama" required>

        <br><br>

        <label>KELAS:</label>
        <br>
        <input type="text" name="Kelas" required>

        <br><br>

        <button type="submit">Simpan</button>

        <br><br>

        <a href="index.php">Kembali</a>
    </form>

</body>
</html>