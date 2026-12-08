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
