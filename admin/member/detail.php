<?php
$page_title = 'Detail Member — Pangeran Gym';
require_once __DIR__ . '/../../includes/header_admin.php';

$id = (int) ($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $newStatus = $_POST['status'] ?? '';
    $aktifSampai = !empty($_POST['aktif_sampai']) ? $_POST['aktif_sampai'] : null;

    if (in_array($newStatus, ['menunggu', 'aktif', 'jatuh_tempo', 'nonaktif'], true)) {
        $up = $koneksi->prepare("UPDATE members SET status = ?, aktif_sampai = ? WHERE id = ?");
        $up->bind_param('ssi', $newStatus, $aktifSampai, $id);
        if ($up->execute()) {
            flash('success', 'Status keanggotaan berhasil diperbarui.');
            go('detail.php?id=' . $id);
        }
    }
}

$st = $koneksi->prepare(
    "SELECT m.*, u.nama, u.email, u.no_hp, pk.nama AS nama_paket
     FROM members m
     JOIN users u ON u.id = m.user_id
     LEFT JOIN paket pk ON pk.id = m.paket_id
     WHERE m.id = ? LIMIT 1"
);
$st->bind_param('i', $id);
$st->execute();
$member = $st->get_result()->fetch_assoc();

if (!$member) {
    flash('error', 'Data member tidak ditemukan.');
    go('index.php');
}

$pay = $koneksi->prepare(
    "SELECT p.*, pk.nama AS nama_paket, mp.nama AS nama_metode
     FROM pembayaran p
     LEFT JOIN paket pk ON pk.id = p.paket_id
     LEFT JOIN metode_pembayaran mp ON mp.id = p.metode_id
     WHERE p.member_id = ?
     ORDER BY p.id DESC"
);
$pay->bind_param('i', $id);
$pay->execute();
$riwayat = $pay->get_result();
?>
<div class="mb-3">
  <a href="index.php" class="btn btn-outline-light btn-sm">&larr; Kembali ke Daftar Member</a>
</div>

<div class="row g-4">
  <div class="col-lg-5">
    <div class="card card-pg">
      <div class="card-header fw-bold">Profil &amp; Status Keanggotaan</div>
      <div class="card-body">
        <dl class="row small mb-3">
          <dt class="col-5 text-secondary">No. Member</dt><dd class="col-7 fw-bold"><?= e($member['no_member']) ?></dd>
          <dt class="col-5 text-secondary">Nama</dt><dd class="col-7"><?= e($member['nama']) ?></dd>
          <dt class="col-5 text-secondary">Email</dt><dd class="col-7"><?= e($member['email']) ?></dd>
          <dt class="col-5 text-secondary">No. HP</dt><dd class="col-7"><?= e($member['no_hp'] ?? '-') ?></dd>
          <dt class="col-5 text-secondary">Tanggal Daftar</dt><dd class="col-7"><?= e($member['tanggal_daftar']) ?></dd>
          <dt class="col-5 text-secondary">Paket Terakhir</dt><dd class="col-7"><?= e($member['nama_paket'] ?? '-') ?></dd>
        </dl>

        <form method="post" class="border-top border-secondary pt-3">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <div class="mb-3">
            <label class="form-label small">Status Member</label>
            <select name="status" class="form-select form-select-sm">
              <?php foreach (['menunggu', 'aktif', 'jatuh_tempo', 'nonaktif'] as $stOpt): ?>
                <option value="<?= $stOpt ?>" <?= $member['status'] === $stOpt ? 'selected' : '' ?>><?= ucfirst(str_replace('_', ' ', $stOpt)) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label small">Aktif Sampai</label>
            <input type="date" name="aktif_sampai" class="form-control form-control-sm" value="<?= e($member['aktif_sampai'] ?? '') ?>">
          </div>
          <button type="submit" class="btn btn-pg btn-sm w-100">Perbarui Keanggotaan</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card card-pg">
      <div class="card-header fw-bold">Riwayat Pembayaran Member</div>
      <div class="table-responsive">
        <table class="table table-pg table-hover align-middle mb-0">
          <thead>
            <tr>
              <th>Jenis</th>
              <th>Periode</th>
              <th>Total</th>
              <th>Metode</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($riwayat->num_rows > 0): ?>
              <?php while ($r = $riwayat->fetch_assoc()): ?>
                <tr>
                  <td><?= e(ucfirst($r['jenis'])) ?></td>
                  <td class="small"><?= e($r['periode_mulai']) ?> s/d <?= e($r['periode_akhir']) ?></td>
                  <td><?= rupiah($r['total']) ?></td>
                  <td><?= e($r['nama_metode'] ?? '-') ?></td>
                  <td><span class="badge bg-secondary"><?= e($r['status']) ?></span></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="5" class="text-center text-secondary py-3">Belum ada riwayat pembayaran.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
