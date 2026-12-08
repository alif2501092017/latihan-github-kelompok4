<?php
$page_title = 'Dashboard Member — Pangeran Gym';
require_once __DIR__ . '/../includes/header_member.php';

$id = user()['id'];

$st = $koneksi->prepare(
    'SELECT m.*, u.email, u.no_hp, pk.nama AS nama_paket
     FROM members m
     JOIN users u ON u.id = m.user_id
     LEFT JOIN paket pk ON pk.id = m.paket_id
     WHERE m.user_id = ?'
);
$st->bind_param('i', $id);
$st->execute();
$m = $st->get_result()->fetch_assoc();

$last = null;
$unreadNotif = 0;
if ($m) {
    $p = $koneksi->prepare(
        'SELECT p.*, pk.nama AS nama_paket, mp.nama AS nama_metode
         FROM pembayaran p
         LEFT JOIN paket pk ON pk.id = p.paket_id
         LEFT JOIN metode_pembayaran mp ON mp.id = p.metode_id
         WHERE p.member_id = ?
         ORDER BY p.id DESC
         LIMIT 1'
    );
    $p->bind_param('i', $m['id']);
    $p->execute();
    $last = $p->get_result()->fetch_assoc();

    $n = $koneksi->prepare("SELECT COUNT(*) c FROM notifikasi WHERE member_id = ? AND dibaca_pada IS NULL");
    $n->bind_param('i', $m['id']);
    $n->execute();
    $unreadNotif = (int) ($n->get_result()->fetch_assoc()['c'] ?? 0);
}
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
  <div>
    <h1 class="h3 fw-bold mb-1">Halo, <?= e(user()['nama']) ?>!</h1>
    <p class="text-secondary small mb-0">Selamat datang di Portal Member Pangeran Gym</p>
  </div>
  <div class="d-flex gap-2">
    <a href="notifikasi.php" class="btn btn-outline-light btn-sm">
      Notifikasi <?php if ($unreadNotif > 0): ?><span class="badge badge-accent ms-1"><?= $unreadNotif ?></span><?php endif; ?>
    </a>
    <a href="pembayaran.php" class="btn btn-pg btn-sm">Bayar Iuran</a>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="card card-pg h-100">
      <div class="card-body">
        <div class="small text-secondary">Nomor Member</div>
        <div class="fw-bold fs-5 mt-1"><?= e($m['no_member'] ?? '-') ?></div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card card-pg h-100">
      <div class="card-body">
        <div class="small text-secondary">Status Member</div>
        <div class="mt-2">
          <?php
            $status = $m['status'] ?? 'menunggu';
            $b = match ($status) {
                'aktif'       => 'success',
                'jatuh_tempo' => 'warning text-dark',
                'nonaktif'    => 'danger',
                default       => 'secondary',
            };
          ?>
          <span class="badge bg-<?= $b ?> fs-6"><?= e(ucfirst(str_replace('_', ' ', $status))) ?></span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card card-pg h-100">
      <div class="card-body">
        <div class="small text-secondary">Paket Aktif</div>
        <div class="fw-bold mt-1"><?= e($m['nama_paket'] ?? '-') ?></div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card card-pg h-100">
      <div class="card-body">
        <div class="small text-secondary">Aktif Sampai</div>
        <div class="fw-bold text-accent mt-1"><?= e($m['aktif_sampai'] ?? 'Belum Aktif') ?></div>
      </div>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-md-6">
    <div class="card card-pg h-100">
      <div class="card-header fw-bold">Pembayaran Terakhir</div>
      <div class="card-body">
        <?php if ($last): ?>
          <dl class="row small mb-3">
            <dt class="col-5 text-secondary">Paket</dt><dd class="col-7 fw-semibold"><?= e($last['nama_paket'] ?? ucfirst($last['jenis'])) ?></dd>
            <dt class="col-5 text-secondary">Total</dt><dd class="col-7 fw-semibold"><?= rupiah($last['total']) ?></dd>
            <dt class="col-5 text-secondary">Metode</dt><dd class="col-7"><?= e($last['nama_metode'] ?? '-') ?></dd>
            <dt class="col-5 text-secondary">Status</dt><dd class="col-7"><span class="badge bg-secondary"><?= e(ucfirst($last['status'])) ?></span></dd>
            <dt class="col-5 text-secondary">Tanggal</dt><dd class="col-7"><?= e($last['created_at']) ?></dd>
          </dl>
        <?php else: ?>
          <p class="text-secondary small">Belum ada riwayat pembayaran.</p>
        <?php endif; ?>
        <a href="riwayat.php" class="btn btn-outline-light btn-sm">Lihat Semua Riwayat</a>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card card-pg h-100">
      <div class="card-header fw-bold">Pengingat &amp; Informasi Gym</div>
      <div class="card-body d-flex flex-column justify-content-between">
        <p class="small text-secondary">
          <?php if (!empty($m['aktif_sampai'])): ?>
            Masa aktif keanggotaan Anda berlaku sampai <strong><?= e($m['aktif_sampai']) ?></strong>. Lakukan perpanjangan sebelum jatuh tempo agar latihan tetap nyaman.
          <?php else: ?>
            Silakan selesaikan pembayaran pertama dan tunggu verifikasi admin untuk mengaktifkan kartu member Anda.
          <?php endif; ?>
        </p>
        <div class="d-flex gap-2 flex-wrap">
          <a href="pembayaran.php" class="btn btn-pg btn-sm">Bayar / Perpanjang</a>
          <a href="../index.php" class="btn btn-outline-light btn-sm">Lihat Fasilitas &amp; Promo</a>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
