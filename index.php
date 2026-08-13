<?php
require_once('koneksi.php');

$no = 1;
$data = mysqli_query($koneksi, "SELECT * FROM siswa");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan CRUD PHP</title>
</head>
<body>

    <h2>Manajemen Siswa</h2>

    <a href="create.php">+ Tambah</a>

    <br><br>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th bgcolor="lightblue">NO</th>
            <th bgcolor="lightblue">NAMA</th>
            <th bgcolor="lightblue">KELAS</th>
            <th bgcolor="lightblue">AKSI</th>
        </tr>

        <?php while ($siswa = mysqli_fetch_assoc($data)) { ?>

        <tr>
            <td><?= $no++ ?></td>
            <td><?= $siswa['Nama']; ?></td>
            <td><?= $siswa['Kelas']; ?></td>
            <td>
                <a href="edit.php?id=<?= $siswa['id'] ?>">Edit</a>
                |
                <a href="delete.php?id=<?= $siswa['id'] ?>"
                   onclick="return confirm('Yakin ingin dihapus?')">
                    Hapus
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

</body>
</html>