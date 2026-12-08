<?php
$page_title = 'Pengingat Jatuh Tempo — Pangeran Gym';
require_once __DIR__ . '/../../includes/header_admin.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $h7 = isset($_POST['kirim_h7']) ? 1 : 0;
    $h3 = isset($_POST['kirim_h3']) ? 1 : 0;
    $h1 = isset($_POST['kirim_h1']) ? 1 : 0;
    $tpl = trim($_POST['template_pesan'] ?? '');

    $up = $koneksi->prepare("UPDATE pengaturan_pengingat SET kirim_h7 = ?, kirim_h3 = ?, kirim_h1 = ?, template_pesan = ? WHERE id = 1");
    $up->bind_param('iiis', $h7, $h3, $h1, $tpl);
    if ($up->execute()) {
        flash('success', 'Pengaturan pengingat berhasil disimpan.');
        go('index.php');
    }
}

$cfg = $koneksi->query("SELECT * FROM pengaturan_pengingat WHERE id = 1")->fetch_assoc();
$jt  = $koneksi->query("SELECT * FROM v_member_jatuh_tempo ORDER BY sisa_hari ASC");
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h1 class="h4 fw-bold mb-0">Pengingat Masa Aktif Member</h1>
  <a href="../../cron/kirim_pengingat.php?manual=1" class="btn btn-pg btn-sm">Jalankan Pengingat Sekarang</a>
</div>

<div class="row g-4">
  <div class="col-lg-5">
    <div class="card card-pg">
      <div class="card-header fw-bold">Konfigurasi Pengingat Otomatis</div>
      <div class="card-body">
        <form method="post">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" id="h7" name="kirim_h7" <?= !empty($cfg['kirim_h7']) ? 'checked' : '' ?>>
            <label class="form-check-label" for="h7">Kirim pengingat H-7 sebelum jatuh tempo</label>
          </div>
          <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" id="h3" name="kirim_h3" <?= !empty($cfg['kirim_h3']) ? 'checked' : '' ?>>
            <label class="form-check-label" for="h3">Kirim pengingat H-3 sebelum jatuh tempo</label>
          </div>
          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="h1" name="kirim_h1" <?= !empty($cfg['kirim_h1']) ? 'checked' : '' ?>>
            <label class="form-check-label" for="h1">Kirim pengingat H-1 sebelum jatuh tempo</label>
          </div>
          <div class="mb-3">
            <label class="form-label small">Template Pesan</label>
            <textarea name="template_pesan" class="form-control" rows="4" required><?= e($cfg['template_pesan'] ?? '') ?></textarea>
            <div class="form-text text-secondary">Placeholder tersedia: <code>{nama}</code>, <code>{tanggal}</code></div>
          </div>
          <button type="submit" class="btn btn-pg btn-sm w-100">Simpan Pengaturan</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card card-pg">
      <div class="card-header fw-bold">Member Mendekati Jatuh Tempo (&le; 7 Hari)</div>
      <div class="table-responsive">
        <table class="table table-pg table-hover align-middle mb-0">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Kontak</th>
              <th>Aktif Sampai</th>
              <th>Sisa Hari</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($jt && $jt->num_rows > 0): ?>
              <?php while ($r = $jt->fetch_assoc()): ?>
                <tr>
                  <td class="fw-semibold"><?= e($r['nama']) ?></td>
                  <td class="small"><?= e($r['no_hp'] ?: $r['email']) ?></td>
                  <td><?= e($r['aktif_sampai']) ?></td>
                  <td><span class="badge bg-danger">H-<?= (int) $r['sisa_hari'] ?></span></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="4" class="text-center text-secondary py-4">Tidak ada member jatuh tempo dalam 7 hari ke depan.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
