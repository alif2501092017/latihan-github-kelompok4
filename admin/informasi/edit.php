<?php
$page_title = 'Edit Informasi — Pangeran Gym';
require_once __DIR__ . '/../../includes/header_admin.php';

$id = (int) ($_GET['id'] ?? 0);
$st = $koneksi->prepare("SELECT * FROM informasi WHERE id = ? LIMIT 1");
$st->bind_param('i', $id);
$st->execute();
$data = $st->get_result()->fetch_assoc();

if (!$data) {
    flash('error', 'Data informasi tidak ditemukan.');
    go('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $judul   = trim($_POST['judul'] ?? '');
    $isi     = trim($_POST['isi'] ?? '');
    $tanggal = $_POST['tanggal'] ?? $data['tanggal'];
    $gambar  = $data['gambar'];

    $baru = upload_file('gambar', 'informasi');
    if ($baru) {
        if (!empty($gambar) && file_exists(__DIR__ . '/../../uploads/informasi/' . $gambar)) {
            unlink(__DIR__ . '/../../uploads/informasi/' . $gambar);
        }
        $gambar = $baru;
    }

    $up = $koneksi->prepare("UPDATE informasi SET judul = ?, isi = ?, tanggal = ?, gambar = ? WHERE id = ?");
    $up->bind_param('ssssi', $judul, $isi, $tanggal, $gambar, $id);
    if ($up->execute()) {
        flash('success', 'Informasi berhasil diperbarui.');
        go('index.php');
    } else {
        flash('error', 'Gagal memperbarui informasi.');
    }
}
?>
<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="card card-pg">
      <div class="card-header fw-bold">Edit Informasi</div>
      <div class="card-body">
        <form method="post" enctype="multipart/form-data">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <div class="mb-3">
            <label class="form-label">Judul Informasi</label>
            <input type="text" name="judul" class="form-control" value="<?= e($data['judul']) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="<?= e($data['tanggal']) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Isi Konten</label>
            <textarea name="isi" class="form-control" rows="5" required><?= e($data['isi']) ?></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Gambar Saat Ini</label>
            <?php if (!empty($data['gambar'])): ?>
              <div class="mb-2">
                <img src="../../uploads/informasi/<?= e($data['gambar']) ?>" width="140" class="rounded">
              </div>
            <?php else: ?>
              <div class="small text-secondary mb-2">Tidak ada gambar.</div>
            <?php endif; ?>
            <input type="file" name="gambar" class="form-control" accept="image/*">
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
