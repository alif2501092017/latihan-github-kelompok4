<?php
$page_title = 'Tambah Informasi — Pangeran Gym';
require_once __DIR__ . '/../../includes/header_admin.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $judul = trim($_POST['judul'] ?? '');
    $isi   = trim($_POST['isi'] ?? '');
    $tanggal = $_POST['tanggal'] ?? date('Y-m-d');
    $uid   = user_login()['id'];

    if ($judul === '' || $isi === '') {
        flash('error', 'Judul dan isi konten wajib diisi.');
    } else {
        $gambar = upload_file('gambar', 'informasi');
        $st = $koneksi->prepare("INSERT INTO informasi (judul, isi, tanggal, gambar, dibuat_oleh) VALUES (?, ?, ?, ?, ?)");
        $st->bind_param('ssssi', $judul, $isi, $tanggal, $gambar, $uid);
        if ($st->execute()) {
            flash('success', 'Informasi berhasil ditambahkan.');
            go('index.php');
        } else {
            flash('error', 'Gagal menambahkan informasi.');
        }
    }
}
?>
<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="card card-pg">
      <div class="card-header fw-bold">Tambah Informasi Baru</div>
      <div class="card-body">
        <form method="post" enctype="multipart/form-data">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <div class="mb-3">
            <label class="form-label">Judul Informasi</label>
            <input type="text" name="judul" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Isi Konten</label>
            <textarea name="isi" class="form-control" rows="5" required></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Gambar Banner (Opsional)</label>
            <input type="file" name="gambar" class="form-control" accept="image/*">
          </div>
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-pg">Simpan Informasi</button>
            <a href="index.php" class="btn btn-outline-light">Kembali</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
