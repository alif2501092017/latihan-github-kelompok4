<?php
require_once __DIR__ . '/fungsi.php';

$pesan = '';
$tipe = 'info';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nama  = trim($_POST['nama'] ?? 'Admin');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $hp    = trim($_POST['no_hp'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $role  = ($_POST['role'] ?? 'admin') === 'kasir' ? 'kasir' : 'admin';

    if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
        $pesan = 'Pastikan nama terisi, email valid, dan sandi minimal 6 karakter.';
        $tipe = 'danger';
    } else {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $st = $koneksi->prepare(
            "INSERT INTO users (nama, email, no_hp, password, role)
             VALUES (?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE nama = VALUES(nama), password = VALUES(password), role = VALUES(role)"
        );
        $st->bind_param('sssss', $nama, $email, $hp, $hash, $role);
        if ($st->execute()) {
            $pesan = "Akun {$role} ({$email}) berhasil dibuat/diperbarui. Hapus file buat_admin.php setelah selesai setup.";
            $tipe = 'success';
        } else {
            $pesan = 'Gagal menyimpan akun: ' . $koneksi->error;
            $tipe = 'danger';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Setup Akun Admin — Pangeran Gym</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/style.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center min-vh-100 auth-page">
  <div class="container py-4">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card card-pg shadow">
          <div class="card-body p-4">
            <h1 class="h5 fw-bold mb-1">Buat / Reset Akun Admin &amp; Kasir</h1>
            <p class="text-secondary small mb-3">Gunakan halaman ini saat instalasi awal database.</p>
            <?php if ($pesan): ?>
              <div class="alert alert-<?= $tipe ?> small"><?= e($pesan) ?></div>
            <?php endif; ?>
            <form method="post">
              <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
              <div class="mb-3">
                <label class="form-label small">Nama</label>
                <input type="text" name="nama" class="form-control" value="Admin Pangeran Gym" required>
              </div>
              <div class="mb-3">
                <label class="form-label small">Email</label>
                <input type="email" name="email" class="form-control" value="admin@gmail.com" required>
              </div>
              <div class="mb-3">
                <label class="form-label small">No. HP</label>
                <input type="text" name="no_hp" class="form-control" value="081234567890">
              </div>
              <div class="mb-3">
                <label class="form-label small">Peran</label>
                <select name="role" class="form-select">
                  <option value="admin">Admin</option>
                  <option value="kasir">Kasir</option>
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label small">Kata Sandi Baru</label>
                <input type="password" name="password" class="form-control" minlength="6" required>
              </div>
              <button type="submit" class="btn btn-pg w-100">Simpan Akun</button>
            </form>
            <div class="text-center mt-3 small">
              <a href="login.php" class="text-accent text-decoration-none">Ke Halaman Login</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
