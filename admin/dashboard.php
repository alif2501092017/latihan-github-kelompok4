<?php
$page_title = 'Dashboard Admin — Pangeran Gym';
require_once __DIR__ . '/../includes/header_admin.php';

$totMember   = (int) ($koneksi->query("SELECT COUNT(*) c FROM members")->fetch_assoc()['c'] ?? 0);
$aktifMember = (int) ($koneksi->query("SELECT COUNT(*) c FROM members WHERE status = 'aktif'")->fetch_assoc()['c'] ?? 0);
$pendingPay  = (int) ($koneksi->query("SELECT COUNT(*) c FROM pembayaran WHERE status = 'menunggu'")->fetch_assoc()['c'] ?? 0);
$jatuhTempo  = (int) ($koneksi->query("SELECT COUNT(*) c FROM v_member_jatuh_tempo")->fetch_assoc()['c'] ?? 0);

$recentPay = $koneksi->query(
    "SELECT p.*, m.no_member, u.nama AS nama_member, pk.nama AS nama_paket
     FROM pembayaran p
     JOIN members m ON m.id = p.member_id
     JOIN users u ON u.id = m.user_id
     LEFT JOIN paket pk ON pk.id = p.paket_id
     ORDER BY p.created_at DESC
     LIMIT 5"
);
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
  <div>
    <h1 class="h3 fw-bold mb-1">Dashboard Admin</h1>
    <p class="text-secondary small mb-0">Ringkasan operasional keanggotaan &amp; pembayaran Pangeran Gym</p>
  </div>
  <div class="d-flex gap-2">
    <a href="pembayaran/tunai.php" class="btn btn-pg btn-sm">+ Pembayaran Tunai</a>
    <a href="pembayaran/index.php" class="btn btn-outline-light btn-sm">Verifikasi Pembayaran</a>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="card card-pg h-100">
      <div class="card-body">
        <div class="text-secondary small">Total Member</div>
        <div class="fs-3 fw-bold mt-1"><?= $totMember ?></div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="card card-pg h-100">
      <div class="card-body">
        <div class="text-secondary small">Member Aktif</div>
        <div class="fs-3 fw-bold text-success mt-1"><?= $aktifMember ?></div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="card card-pg h-100">
      <div class="card-body">
        <div class="text-secondary small">Menunggu Verifikasi</div>
        <div class="fs-3 fw-bold text-warning mt-1"><?= $pendingPay ?></div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="card card-pg h-100">
      <div class="card-body">
        <div class="text-secondary small">Jatuh Tempo (&le; 7 Hari)</div>
        <div class="fs-3 fw-bold text-danger mt-1"><?= $jatuhTempo ?></div>
      </div>
    </div>
  </div>
</div>

<div class="card card-pg">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span class="fw-bold">Transaksi Pembayaran Terbaru</span>
    <a href="pembayaran/index.php" class="small text-accent text-decoration-none">Lihat Semua &rarr;</a>
  </div>
  <div class="table-responsive">
    <table class="table table-pg table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>No. Member</th>
          <th>Nama</th>
          <th>Paket</th>
          <th>Total</th>
          <th>Status</th>
          <th>Tanggal</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($recentPay && $recentPay->num_rows > 0): ?>
          <?php while ($r = $recentPay->fetch_assoc()): ?>
            <tr>
              <td><?= e($r['no_member']) ?></td>
              <td><?= e($r['nama_member']) ?></td>
              <td><?= e($r['nama_paket'] ?? ucfirst($r['jenis'])) ?></td>
              <td><?= rupiah($r['total']) ?></td>
              <td>
                <?php
                  $badge = match ($r['status']) {
                      'disetujui' => 'success',
                      'ditolak'   => 'danger',
                      default     => 'warning text-dark',
                  };
                ?>
                <span class="badge bg-<?= $badge ?>"><?= e(ucfirst($r['status'])) ?></span>
              </td>
              <td class="small text-secondary"><?= e($r['created_at']) ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada transaksi pembayaran.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
