<?php
require __DIR__ . '/koneksi.php';

$query = mysqli_query($koneksi, "SELECT id, nis, nama, kelas, jurusan FROM siswa ORDER BY id ASC");
if (!$query) {
  die('Gagal mengambil data siswa: ' . mysqli_error($koneksi));
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body class="d-flex flex-column min-vh-100"       >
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

<!--MAIN CONTENT-->
<div class="container mt-5">
<div class="card">
  <div class="card-header">
    Data Siswa
  </div>
  <div class="card-body">
    <a href="tambah.php" class="btn btn-primary">Tambah Siswa</a>
    <table class="table table-bordered mt-3">
  <thead>
    <tr>
      <th scope="col">NO</th>
      <th scope="col">NIS</th>
      <th scope="col">NAMA</th>
      <th scope="col">KELAS</th>
      <th scope="col">JURUSAN</th>
      <th scope="col">AKSI</th>
    </tr>
  </thead>
  <tbody>
    <?php if (mysqli_num_rows($query) === 0): ?>
      <tr><td colspan="4" class="text-center">Belum ada data siswa.</td></tr>
    <?php else: ?>
      <?php $no = 1; while ($data = mysqli_fetch_assoc($query)): ?>
        <tr>
          <th scope="row"><?= $no++ ?></th>
          <td><?= htmlspecialchars($data['nis'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($data['nama'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($data['kelas'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($data['jurusan'], ENT_QUOTES, 'UTF-8') ?></td>
          <td>
            <a href="edit.php?id=<?= (int) $data['id'] ?>" class="btn btn-warning">Edit</a>
            <a href="hapus.php?id=<?= (int) $data['id'] ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
          </td>
        </tr>
      <?php endwhile; ?>
    <?php endif; ?>
  </tbody>
</table>
  </div>
</div>
</div>
<!--MAIN CONTENT END-->

<!--FOOTER-->
<footer class="bg-primary text-center text-lg-start mt-auto">
        <div class="container p-4">
            <p>&copy; 2026 StudentAPP. All rights reserved.</p>
        </div>
    </footer>
<!--FOOTER END-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>                                 