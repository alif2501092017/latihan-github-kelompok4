<?php
$page_title = 'Edit Fasilitas — Pangeran Gym';
require_once __DIR__ . '/../../includes/header_admin.php';

$id = (int) ($_GET['id'] ?? 0);
$st = $koneksi->prepare("SELECT * FROM fasilitas WHERE id = ? LIMIT 1");
$st->bind_param('i', $id);
$st->execute();
$fasilitas = $st->get_result()->fetch_assoc();

if (!$fasilitas) {
    flash('error', 'Data fasilitas tidak ditemukan.');
    go('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nama = trim($_POST['nama'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');
    $gambar = $fasilitas['gambar'];

    $baru = upload_file('gambar', 'fasilitas');
    if ($baru) {
        if (!empty($gambar) && file_exists(__DIR__ . '/../../uploads/fasilitas/' . $gambar)) {
            unlink(__DIR__ . '/../../uploads/fasilitas/' . $gambar);
        }
        $gambar = $baru;
    }

    $up = $koneksi->prepare("UPDATE fasilitas SET nama = ?, keterangan = ?, gambar = ? WHERE id = ?");
    $up->bind_param('sssi', $nama, $keterangan, $gambar, $id);
    if ($up->execute()) {
        flash('success', 'Fasilitas berhasil diperbarui.');
        go('index.php');
    } else {
        flash('error', 'Gagal memperbarui fasilitas.');
    }
}
?>
<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="card card-pg">
      <div class="card-header fw-bold">Edit Fasilitas</div>
      <div class="card-body">
        <form method="post" enctype="multipart/form-data">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <div class="mb-3">
            <label class="form-label">Nama Fasilitas</label>
            <input type="text" name="nama" class="form-control" value="<?= e($fasilitas['nama']) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="4" required><?= e($fasilitas['keterangan']) ?></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Foto Fasilitas</label>
            <?php if (!empty($fasilitas['gambar'])): ?>
              <div class="mb-2">
                <img src="../../uploads/fasilitas/<?= e($fasilitas['gambar']) ?>" width="140" class="rounded">
              </div>
            <?php endif; ?>
            <input type="file" name="gambar" class="form-control" accept="image/*">
            <div class="form-text text-secondary">Biarkan kosong jika tidak ingin mengganti foto.</div>
          </div>
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-pg">Simpan Perubahan</button>
            <a href="index.php" class="btn btn-outline-light">Kembali</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
