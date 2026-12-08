<?php
$page_title = 'Kelola Pembayaran — Pangeran Gym';
require_once __DIR__ . '/../../includes/header_admin.php';

$statusFilter = $_GET['status'] ?? '';
$sql = "SELECT p.*, m.no_member, u.nama AS nama_member, pk.nama AS nama_paket, mp.nama AS nama_metode
        FROM pembayaran p
        JOIN members m ON m.id = p.member_id
        JOIN users u ON u.id = m.user_id
        LEFT JOIN paket pk ON pk.id = p.paket_id
        LEFT JOIN metode_pembayaran mp ON mp.id = p.metode_id";
if (in_array($statusFilter, ['menunggu', 'disetujui', 'ditolak'], true)) {
    $sql .= " WHERE p.status = '" . $koneksi->real_escape_string($statusFilter) . "'";
}
$sql .= " ORDER BY FIELD(p.status, 'menunggu', 'disetujui', 'ditolak'), p.id DESC";
$rows = $koneksi->query($sql);
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h1 class="h4 fw-bold mb-0">Verifikasi &amp; Riwayat Pembayaran</h1>
  <div class="d-flex gap-2">
    <a href="tunai.php" class="btn btn-pg btn-sm">+ Input Pembayaran Tunai</a>
  </div>
</div>

<div class="mb-3 d-flex gap-2 flex-wrap">
  <a href="index.php" class="btn btn-sm <?= $statusFilter === '' ? 'btn-light' : 'btn-outline-light' ?>">Semua</a>
  <a href="index.php?status=menunggu" class="btn btn-sm <?= $statusFilter === 'menunggu' ? 'btn-warning' : 'btn-outline-warning' ?>">Menunggu</a>
  <a href="index.php?status=disetujui" class="btn btn-sm <?= $statusFilter === 'disetujui' ? 'btn-success' : 'btn-outline-success' ?>">Disetujui</a>
  <a href="index.php?status=ditolak" class="btn btn-sm <?= $statusFilter === 'ditolak' ? 'btn-danger' : 'btn-outline-danger' ?>">Ditolak</a>
</div>

<div class="card card-pg">
  <div class="table-responsive">
    <table class="table table-pg table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Member</th>
          <th>Paket &amp; Periode</th>
          <th>Metode</th>
          <th>Total</th>
          <th>Bukti</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($rows && $rows->num_rows > 0): ?>
          <?php while ($r = $rows->fetch_assoc()): ?>
            <tr>
              <td>
                <div class="fw-semibold"><?= e($r['nama_member']) ?></div>
                <div class="small text-secondary"><?= e($r['no_member']) ?></div>
              </td>
              <td>
                <div><?= e($r['nama_paket'] ?? ucfirst($r['jenis'])) ?></div>
                <div class="small text-secondary"><?= e($r['periode_mulai']) ?> s/d <?= e($r['periode_akhir']) ?></div>
              </td>
              <td><?= e($r['nama_metode'] ?? '-') ?></td>
              <td class="fw-semibold"><?= rupiah($r['total']) ?></td>
              <td>
                <?php if (!empty($r['bukti_transfer'])): ?>
                  <a href="../../uploads/bukti/<?= e($r['bukti_transfer']) ?>" target="_blank" class="btn btn-outline-info btn-sm">Lihat Bukti</a>
                <?php else: ?>
                  <span class="text-secondary small">-</span>
                <?php endif; ?>
              </td>
              <td>
                <?php
                  $b = match ($r['status']) {
                      'disetujui' => 'success',
                      'ditolak'   => 'danger',
                      default     => 'warning text-dark',
                  };
                ?>
                <span class="badge bg-<?= $b ?>"><?= e(ucfirst($r['status'])) ?></span>
                <?php if (!empty($r['no_struk'])): ?>
                  <div class="small text-secondary mt-1"><?= e($r['no_struk']) ?></div>
                <?php endif; ?>
              </td>
              <td class="text-end">
                <?php if ($r['status'] === 'menunggu'): ?>
                  <form method="post" action="proses.php" class="d-inline">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                    <input type="hidden" name="aksi" value="setujui">
                    <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Setujui pembayaran ini?')">Setujui</button>
                  </form>
                  <form method="post" action="proses.php" class="d-inline" onsubmit="var a=prompt('Alasan penolakan:'); if(!a) return false; this.alasan.value=a;">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                    <input type="hidden" name="aksi" value="tolak">
                    <input type="hidden" name="alasan" value="">
                    <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                  </form>
                <?php else: ?>
                  <span class="small text-secondary">Selesai</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="7" class="text-center text-secondary py-4">Tidak ada data pembayaran.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
