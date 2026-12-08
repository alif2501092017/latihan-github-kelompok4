<?php
$page_title = 'Riwayat Pembayaran — Pangeran Gym';
require_once __DIR__ . '/../includes/header_member.php';

$uid = user()['id'];
$stMem = $koneksi->prepare("SELECT id FROM members WHERE user_id = ? LIMIT 1");
$stMem->bind_param('i', $uid);
$stMem->execute();
$member = $stMem->get_result()->fetch_assoc();
$memberId = (int) ($member['id'] ?? 0);

$st = $koneksi->prepare(
    'SELECT p.*, pk.nama AS nama_paket, mp.nama AS nama_metode
     FROM pembayaran p
     LEFT JOIN paket pk ON pk.id = p.paket_id
     LEFT JOIN metode_pembayaran mp ON mp.id = p.metode_id
     WHERE p.member_id = ?
     ORDER BY p.id DESC'
);
$st->bind_param('i', $memberId);
$st->execute();
$rows = $st->get_result();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 fw-bold mb-0">Riwayat Pembayaran</h1>
  <a href="pembayaran.php" class="btn btn-pg btn-sm">+ Bayar Iuran</a>
</div>

<div class="card card-pg">
  <div class="table-responsive">
    <table class="table table-pg table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>No</th>
          <th>Paket / Jenis</th>
          <th>Periode Aktif</th>
          <th>Metode</th>
          <th>Total</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($rows->num_rows > 0): ?>
          <?php $i = 1; while ($r = $rows->fetch_assoc()): ?>
            <tr>
              <td><?= $i++ ?></td>
              <td>
                <div class="fw-semibold"><?= e($r['nama_paket'] ?? ucfirst($r['jenis'])) ?></div>
                <?php if (!empty($r['no_struk'])): ?>
                  <div class="small text-secondary"><?= e($r['no_struk']) ?></div>
                <?php endif; ?>
              </td>
              <td class="small"><?= e($r['periode_mulai']) ?> s/d <?= e($r['periode_akhir']) ?></td>
              <td><?= e($r['nama_metode'] ?? '-') ?></td>
              <td class="fw-semibold"><?= rupiah($r['total']) ?></td>
              <td>
                <?php
                  $b = match ($r['status']) {
                      'disetujui' => 'success',
                      'ditolak'   => 'danger',
                      default     => 'warning text-dark',
                  };
                ?>
                <span class="badge bg-<?= $b ?>"><?= e(ucfirst($r['status'])) ?></span>
                <?php if ($r['status'] === 'ditolak' && !empty($r['alasan_tolak'])): ?>
                  <div class="small text-danger mt-1"><?= e($r['alasan_tolak']) ?></div>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada riwayat pembayaran.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
