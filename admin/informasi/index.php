<?php
$page_title = 'Kelola Informasi — Pangeran Gym';
require_once __DIR__ . '/../../includes/header_admin.php';

$result = $koneksi->query(
    "SELECT i.*, u.nama AS pembuat
     FROM informasi i
     LEFT JOIN users u ON u.id = i.dibuat_oleh
     ORDER BY i.tanggal DESC, i.id DESC"
);
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 fw-bold mb-0">Daftar Informasi &amp; Pengumuman</h1>
  <a href="tambah.php" class="btn btn-pg btn-sm">+ Tambah Informasi</a>
</div>

<div class="card card-pg">
  <div class="table-responsive">
    <table class="table table-pg table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>No</th>
          <th>Judul</th>
          <th>Tanggal</th>
          <th>Gambar</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td>
                <div class="fw-semibold"><?= e($row['judul']) ?></div>
                <div class="small text-secondary"><?= e(mb_strimwidth($row['isi'], 0, 80, '...')) ?></div>
              </td>
              <td class="small"><?= e($row['tanggal']) ?></td>
              <td>
                <?php if (!empty($row['gambar'])): ?>
                  <img src="../../uploads/informasi/<?= e($row['gambar']) ?>" width="72" height="48" class="rounded object-fit-cover" alt="Gambar">
                <?php else: ?>
                  <span class="text-secondary small">-</span>
                <?php endif; ?>
              </td>
              <td class="text-end">
                <a href="edit.php?id=<?= (int) $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <form method="post" action="hapus.php" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus informasi ini?')">
                  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada informasi.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
