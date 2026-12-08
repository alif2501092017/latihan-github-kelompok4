<?php
$page_title = 'Data Member — Pangeran Gym';
require_once __DIR__ . '/../../includes/header_admin.php';

$q = trim($_GET['q'] ?? '');
$statusFilter = $_GET['status'] ?? '';

$sql = "SELECT m.*, u.nama, u.email, u.no_hp, pk.nama AS nama_paket
        FROM members m
        JOIN users u ON u.id = m.user_id
        LEFT JOIN paket pk ON pk.id = m.paket_id
        WHERE 1=1";
$params = [];
$types = '';

if ($q !== '') {
    $sql .= " AND (u.nama LIKE ? OR u.email LIKE ? OR m.no_member LIKE ?)";
    $like = "%{$q}%";
    $params[] = $like; $params[] = $like; $params[] = $like;
    $types .= 'sss';
}
if ($statusFilter !== '' && in_array($statusFilter, ['menunggu', 'aktif', 'jatuh_tempo', 'nonaktif'], true)) {
    $sql .= " AND m.status = ?";
    $params[] = $statusFilter;
    $types .= 's';
}
$sql .= " ORDER BY m.id DESC";

$st = $koneksi->prepare($sql);
if ($params) {
    $st->bind_param($types, ...$params);
}
$st->execute();
$rows = $st->get_result();
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h1 class="h4 fw-bold mb-0">Data Member</h1>
  <form method="get" class="d-flex gap-2">
    <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari nama / no member..." value="<?= e($q) ?>">
    <select name="status" class="form-select form-select-sm">
      <option value="">Semua Status</option>
      <?php foreach (['menunggu', 'aktif', 'jatuh_tempo', 'nonaktif'] as $stOpt): ?>
        <option value="<?= $stOpt ?>" <?= $statusFilter === $stOpt ? 'selected' : '' ?>><?= ucfirst(str_replace('_', ' ', $stOpt)) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-pg btn-sm">Filter</button>
  </form>
</div>

<div class="card card-pg">
  <div class="table-responsive">
    <table class="table table-pg table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>No. Member</th>
          <th>Nama</th>
          <th>Kontak</th>
          <th>Paket</th>
          <th>Aktif Sampai</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($rows && $rows->num_rows > 0): ?>
          <?php while ($r = $rows->fetch_assoc()): ?>
            <tr>
              <td class="fw-semibold"><?= e($r['no_member']) ?></td>
              <td><?= e($r['nama']) ?></td>
              <td class="small">
                <div><?= e($r['email']) ?></div>
                <div class="text-secondary"><?= e($r['no_hp'] ?? '-') ?></div>
              </td>
              <td><?= e($r['nama_paket'] ?? '-') ?></td>
              <td><?= e($r['aktif_sampai'] ?? '-') ?></td>
              <td>
                <?php
                  $b = match ($r['status']) {
                      'aktif'       => 'success',
                      'jatuh_tempo' => 'warning text-dark',
                      'nonaktif'    => 'danger',
                      default       => 'secondary',
                  };
                ?>
                <span class="badge bg-<?= $b ?>"><?= e(ucfirst(str_replace('_', ' ', $r['status']))) ?></span>
              </td>
              <td class="text-end">
                <a href="detail.php?id=<?= (int) $r['id'] ?>" class="btn btn-outline-light btn-sm">Detail</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="7" class="text-center text-secondary py-4">Tidak ada data member ditemukan.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
