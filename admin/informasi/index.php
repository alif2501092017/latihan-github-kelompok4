<?php
$page_title = 'Kelola Fasilitas — Pangeran Gym';
require_once __DIR__ . '/../../includes/header_admin.php';

$result = $koneksi->query("SELECT * FROM fasilitas ORDER BY id DESC");
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 fw-bold mb-0">Daftar Fasilitas Gym</h1>
  <a href="tambah.php" class="btn btn-pg btn-sm">+ Tambah Fasilitas</a>
</div>

<div class="card card-pg">
  <div class="table-responsive">
    <table class="table table-pg table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>No</th>
          <th>Foto</th>
          <th>Nama Fasilitas</th>
          <th>Keterangan</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td>
                <?php if (!empty($row['gambar'])): ?>
                  <img src="../../uploads/fasilitas/<?= e($row['gambar']) ?>" alt="Foto" width="72" height="48" class="rounded object-fit-cover">
                <?php else: ?>
                  <span class="text-secondary small">-</span>
                <?php endif; ?>
              </td>
              <td class="fw-semibold"><?= e($row['nama']) ?></td>
              <td class="small text-secondary"><?= e($row['keterangan'] ?? '-') ?></td>
              <td class="text-end">
                <a href="edit.php?id=<?= (int) $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <form method="post" action="hapus.php" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus fasilitas ini?')">
                  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada data fasilitas.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
