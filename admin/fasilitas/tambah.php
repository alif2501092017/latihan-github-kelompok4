<?php
$page_title = 'Tambah Fasilitas — Pangeran Gym';
require_once __DIR__ . '/../../includes/header_admin.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nama = trim($_POST['nama'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');

    if ($nama === '') {
        flash('error', 'Nama fasilitas wajib diisi.');
    } else {
        $gambar = upload_file('gambar', 'fasilitas');
        $st = $koneksi->prepare("INSERT INTO fasilitas (nama, keterangan, gambar) VALUES (?, ?, ?)");
        $st->bind_param('sss', $nama, $keterangan, $gambar);
        if ($st->execute()) {
            flash('success', 'Fasilitas berhasil ditambahkan.');
            go('index.php');
        } else {
            flash('error', 'Gagal menyimpan fasilitas.');
        }
    }
}
?>
<<<<<<< HEAD
<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="card card-pg">
      <div class="card-header fw-bold">Tambah Fasilitas Gym Baru</div>
      <div class="card-body">
        <form method="post" enctype="multipart/form-data">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <div class="mb-3">
            <label for="nama" class="form-label">Nama Fasilitas</label>
            <input type="text" class="form-control" id="nama" name="nama" required>
          </div>
          <div class="mb-3">
            <label for="keterangan" class="form-label">Keterangan</label>
            <textarea class="form-control" id="keterangan" name="keterangan" rows="4" required></textarea>
          </div>
          <div class="mb-3">
            <label for="gambar" class="form-label">Foto Fasilitas (Opsional)</label>
            <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
            <div class="form-text text-secondary">Format: JPG, JPEG, PNG, WEBP (Maks. 3 MB).</div>
          </div>
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-pg">Simpan Fasilitas</button>
            <a href="index.php" class="btn btn-outline-light">Kembali</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
=======

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Fasilitas Gym</title>
    <!-- Sesuaikan path CSS/Framework sesuai header admin project kalian -->
    <link rel="stylesheet" href="../../assets/style.css">
</head>

<body>
    <div class="container mt-4">
        <h3>Tambah Fasilitas Gym Baru</h3>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="nama_fasilitas" class="form-label">Nama Fasilitas</label>
                <input type="text" class="form-control" id="nama_fasilitas" name="nama_fasilitas" required>
            </div>
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required></textarea>
            </div>
            <div class="mb-3">
                <label for="gambar" class="form-label">Foto Fasilitas (Opsional)</label>
                <input type="file" class="form-control" id="gambar" name="gambar">
                <small class="text-muted">Format yang didukung: JPG, JPEG, PNG, WEBP.</small>
            </div>
            <button type="submit" name="simpan" class="btn btn-success">Simpan Fasilitas</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>

</html>
>>>>>>> 86e97604cfb5a885241f1a0e544b1ad31c5b0766
