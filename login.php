<?php
require_once __DIR__ . '/fungsi.php';

// Jika sudah login, langsung arahkan sesuai peran
if ($u = user_login()) {
    go($u['role'] === 'member' ? 'member/dashboard.php' : 'admin/dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    if (terlalu_banyak_gagal()) {
        $error = 'Terlalu banyak percobaan login. Silakan coba lagi dalam 5 menit.';
    } else {
        $id   = trim($_POST['identitas'] ?? '');
        $pass = $_POST['password'] ?? '';

        $st = $koneksi->prepare(
            "SELECT u.id, u.nama, u.password, u.role, m.status
             FROM users u
             LEFT JOIN members m ON m.user_id = u.id
             WHERE u.email = ? OR m.no_member = ?
             LIMIT 1"
        );
        $st->bind_param('ss', $id, $id);
        $st->execute();
        $u = $st->get_result()->fetch_assoc();

        if ($u && password_verify($pass, $u['password'])) {
            if ($u['role'] === 'member' && ($u['status'] ?? '') === 'nonaktif') {
                $error = 'Akun member Anda sedang nonaktif. Silakan hubungi CS Pangeran Gym.';
            } else {
                masuk($u);
                go($u['role'] === 'member' ? 'member/dashboard.php' : 'admin/dashboard.php');
            }
        } else {
            if (!$u) {
                password_verify($pass, hash_palsu());
            }
            catat_gagal();
            $error = 'Email / Nomor Member atau kata sandi salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login — Pangeran Gym</title>
  <!-- Tambahkan ini di dalam tag <head> -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100 auth-page">
  <div class="container my-auto py-5">
    <div class="row justify-content-center">
      <div class="col-md-5 col-lg-4">
        <div class="card card-pg shadow-lg">
          <div class="card-body p-4">
            <div class="text-center mb-4">
              <img src="assets/img/logopangeran.png" alt="Logo Pangeran Gym" class="img-fluid mb-3" style="max-height: 85px;">
              <h1 class="h4 fw-bold mb-1">Masuk Pangeran Gym</h1>
              <p class="text-secondary small mb-0">Satu pintu masuk untuk menuju hidup sehat</p>
            </div>

            <?php if ($msg = flash('success')): ?>
              <div class="alert alert-success py-2 small"><?= e($msg) ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
              <div class="alert alert-danger py-2 small"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="post" autocomplete="off">
              <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

              <div class="mb-3">
                <label for="identitas" class="form-label small fw-semibold">Email atau Nomor Member</label>
                <input id="identitas" name="identitas" type="text" class="form-control"
                       placeholder="Contoh: admin@gmail.com / PG261100001"
                       required autofocus value="<?= e($_POST['identitas'] ?? '') ?>">
              </div>

              <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <label for="password" class="form-label small fw-semibold mb-0">Kata Sandi</label>
                  <a href="member/lupa_sandi.php" class="small text-accent text-decoration-none">Lupa sandi?</a>
                </div>
                <div class="input-group">
  <input id="password" name="password" type="password" class="form-control" placeholder="Masukkan kata sandi" required>
  <button type="button" class="btn btn-outline-secondary"
          onclick="var i=document.getElementById('password');var s=i.type==='password';i.type=s?'text':'password';this.innerHTML=s?'<i class=\'bi bi-eye-slash\'></i>':'<i class=\'bi bi-eye\'></i>';">
    <i class="bi bi-eye"></i>
  </button>
</div>
              </div>

              <button class="btn btn-pg w-100 py-2 mt-2" type="submit">Login</button>
            </form>

            <hr class="my-4 border-secondary">

            <div class="text-center small">
              <p class="mb-2">Belum punya akun member? <a href="member/daftar.php" class="text-accent fw-semibold text-decoration-none">Daftar Sekarang</a></p>
              <a href="index.php" class="text-secondary text-decoration-none">&larr; Kembali ke Beranda</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
