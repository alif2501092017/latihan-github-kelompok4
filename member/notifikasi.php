<?php
$page_title = 'Notifikasi — Pangeran Gym';
require_once __DIR__ . '/../includes/header_member.php';

$uid = user()['id'];
$stMem = $koneksi->prepare("SELECT id FROM members WHERE user_id = ? LIMIT 1");
$stMem->bind_param('i', $uid);
$stMem->execute();
$member = $stMem->get_result()->fetch_assoc();
$memberId = (int) ($member['id'] ?? 0);

// Tandai semua notifikasi telah dibaca saat halaman dibuka
if ($memberId > 0) {
    $upd = $koneksi->prepare("UPDATE notifikasi SET dibaca_pada = NOW() WHERE member_id = ? AND dibaca_pada IS NULL");
    $upd->bind_param('i', $memberId);
    $upd->execute();
}

$st = $koneksi->prepare(
    'SELECT *
     FROM notifikasi
     WHERE member_id = ?
     ORDER BY id DESC
     LIMIT 20'
);
$st->bind_param('i', $memberId);
$st->execute();
$rows = $st->get_result();
?>
<h1 class="h4 fw-bold mb-3">Notifikasi Member</h1>

<?php if ($rows->num_rows === 0): ?>
  <div class="card card-pg">
    <div class="card-body text-center text-secondary py-4">Belum ada notifikasi.</div>
  </div>
<?php else: ?>
  <div class="d-flex flex-column gap-3">
    <?php while ($r = $rows->fetch_assoc()): ?>
      <div class="card card-pg">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start mb-1">
            <h2 class="h6 fw-bold mb-0"><?= e($r['judul']) ?></h2>
            <span class="small text-secondary"><?= e($r['created_at']) ?></span>
          </div>
          <p class="small text-light mb-0"><?= nl2br(e($r['isi'])) ?></p>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
<?php endif; ?>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
