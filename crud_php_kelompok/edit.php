<?php
include "koneksi.php";

$id = $_GET['id'];

if (isset($_POST['update'])) {
    $nis = mysqli_real_escape_string($koneksi, $_POST['nis']);
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kelas = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan']);

    $query = "UPDATE siswa SET nis='$nis', nama='$nama', kelas='$kelas', jurusan='$jurusan' WHERE id='$id'";
    if (mysqli_query($koneksi, $query)) {
        header("Location: home.php");
        exit;
    } else {
        echo "Gagal update data: " . mysqli_error($koneksi);
    }
}

$hasil = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id='$id'");
$data  = mysqli_fetch_assoc($hasil);

if (!$data) {
    die("Data tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body>
<!--NAV-->   
<nav class="navbar bg-dark border-bottom border-body" data-bs-theme="dark">
 <div class="container-fluid">
    <a class="navbar-brand" href="home.php">StudentAPP</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="home.php">Data Siswa</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<!--NAV END-->
<div class="container mt-5">
<div class="card">
  <div class="card-header">
    Data Siswa
  </div>
  <div class="card-body">
    <div class="container mt-4">
  <div class="col-12 col-md-6">
<h2>Edit Data Siswa</h2>

<form method="POST" action="edit.php?id=<?= $data['id'] ?>">
    <div>
        <label class="form-label" for="NIS">NIS</label>
        <input type="text" class="form-control" name="nis" value="<?= htmlspecialchars($data['nis']) ?>" required>
    </div>
    <div>
        <label class="form-label" for="nama">Nama</label>
        <input type="text" class="form-control" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>
    </div>
    <div>
        <label class="form-label" for="kelas">Kelas</label>
        <input type="text" class="form-control" name="kelas" value="<?= htmlspecialchars($data['kelas']) ?>" required>
    </div>
    <div>
        <label class="form-label" for="jurusan">Jurusan</label>
        <select class="form-select" id="jurusan" name="jurusan" required>
            <option value="">Pilih jurusan</option>
            <option value="PPLG" <?= $data['jurusan'] === 'PPLG' ? 'selected' : '' ?>>PPLG</option>
            <option value="TJKT" <?= $data['jurusan'] === 'TJKT' ? 'selected' : '' ?>>TJKT</option>
            <option value="PS" <?= $data['jurusan'] === 'PS' ? 'selected' : '' ?>>PS</option>
            <option value="MPLB" <?= $data['jurusan'] === 'MPLB' ? 'selected' : '' ?>>PS</option>
            <option value="AKKUL" <?= $data['jurusan'] === 'AKKUL' ? 'selected' : '' ?>>MPLB</option>
        </select>
    </div>
    <br>
    <button class="btn btn-primary" type="submit" name="update">Update</button>
    <button class="btn btn-secondary" type="button" onclick="window.location.href='home.php'">Batal</button>
    </div>
    </div>
  </div>
  
</form>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>
</html>