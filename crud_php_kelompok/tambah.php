<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $nis     = mysqli_real_escape_string($koneksi, $_POST['nis']);
    $nama    = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kelas   = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan']);

    $query = "INSERT INTO siswa (nis, nama, kelas, jurusan) VALUES ('$nis', '$nama', '$kelas', '$jurusan')";
    if (mysqli_query($koneksi, $query)) {
        header("Location: home.php");
        exit;
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Siswa</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="d-flex flex-column min-vh-100">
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
    <h2>Tambah Data Siswa</h2>
    <form method="POST" action="tambah.php">
      <div class="mb-2">
        <label class="form-label" for="nis">NIS</label>
        <input class="form-control" id="nis" type="text" name="nis" required>
      </div>
     <div class="mb-2">
        <label class="form-label" for="nama">Nama</label>
        <input class="form-control" id="nama" type="text" name="nama" required>
      </div>
      <div class="mb-2">
        <label class="form-label" for="kelas">Kelas</label>
        <input class="form-control" id="kelas" type="text" name="kelas" required>
      </div>
      <div class="mb-4">
        <label class="form-label" for="jurusan">Jurusan</label>
        <select class="form-select" id="jurusan" name="jurusan" required>
          <option value="">Pilih jurusan</option>
          <option value="PPLG">PPLG</option>
          <option value="TJKT">TJKT</option>
          <option value="PS">PS</option>
          <option value="MPLB">MPLB</option>
          <option value="AKKUL">AKKUL</option>
        </select>
      </div>
      <button class="btn btn-primary" type="submit" name="simpan">Simpan</button>
      <button class="btn btn-secondary" type="button" onclick="window.location.href='home.php'">Batal</button>
    </form>
  </div>
</div>
 </div>
</div>
 </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
</body>
</html>