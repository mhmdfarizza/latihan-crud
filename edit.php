<?php
include("koneksi.php");
$id = $_GET['id'];
$result = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id='$id'");
$data = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['Nama'];
    $kelas = $_POST['Kelas'];

    $query = "UPDATE siswa SET Nama = '$nama', Kelas = '$kelas' WHERE id = '$id'";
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
    <title>Tambah data</title>
</head>
<body>

    <h2>Tambah data siswa</h2>

    <form method="POST">
        <input type="hidden" name="id" value="<?= $data['id'] ?>">
        <label>NAMA:</label>
        <br>
        <input type="text" name="Nama" value="<?= $data['Nama'] ?>" required>
        <br><br>
        <label>KELAS:</label>
        <br>
        <input type="text" name="Kelas" value="<?= $data['Kelas'] ?>" required>
        <br><br>
        <button type="submit">Simpan</button>
        <br><br>
        <a href="index.php">Kembali</a>
    </form>

</body>
</html>