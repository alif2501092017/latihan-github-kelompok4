<?php
require_once __DIR__ . '/../fungsi.php';

$pesan = '';
$tipe = 'info';
$step = 'request';
$tokenParam = trim($_GET['token'] ?? $_POST['token'] ?? '');
$emailParam = strtolower(trim($_GET['email'] ?? $_POST['email'] ?? ''));

if ($tokenParam !== '' && $emailParam !== '') {
    $step = 'reset';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $aksi = $_POST['aksi'] ?? 'request';

    if ($aksi === 'request') {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $st = $koneksi->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $st->bind_param('s', $email);
        $st->execute();
        $u = $st->get_result()->fetch_assoc();

        if ($u) {
            $rawToken = bin2hex(random_bytes(16));
            $hashToken = hash('sha256', $rawToken);
            $ins = $koneksi->prepare(
                "INSERT INTO password_reset_tokens (email, token, created_at)
                 VALUES (?, ?, NOW())
                 ON DUPLICATE KEY UPDATE token = VALUES(token), created_at = NOW()"
            );
            $ins->bind_param('ss', $email, $hashToken);
            $ins->execute();

            $resetLink = 'lupa_sandi.php?email=' . urlencode($email) . '&token=' . urlencode($rawToken);
            $pesan = 'Token pemulihan dibuat. Karena berjalan di server lokal, gunakan tautan berikut untuk mengatur sandi baru: ' . $resetLink;
            $tipe = 'success';
        } else {
            $pesan = 'Jika email terdaftar, tautan pemulihan kata sandi telah dibuat.';
            $tipe = 'info';
        }
    } elseif ($aksi === 'reset') {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $token = trim($_POST['token'] ?? '');
        $passBaru = $_POST['password_baru'] ?? '';

        if (strlen($passBaru) < 8) {
            $pesan = 'Kata sandi baru minimal 8 karakter.';
            $tipe = 'danger';
            $step = 'reset';
        } else {
            $hashToken = hash('sha256', $token);
            $st = $koneksi->prepare("SELECT * FROM password_reset_tokens WHERE email = ? AND token = ? LIMIT 1");
            $st->bind_param('ss', $email, $hashToken);
            $st->execute();
            $tok = $st->get_result()->fetch_assoc();

            if ($tok) {
                $newHash = password_hash($passBaru, PASSWORD_DEFAULT);
                $up = $koneksi->prepare("UPDATE users SET password = ? WHERE email = ?");
                $up->bind_param('ss', $newHash, $email);
                $up->execute();

                $del = $koneksi->prepare("DELETE FROM password_reset_tokens WHERE email = ?");
                $del->bind_param('s', $email);
                $del->execute();

                flash('success', 'Kata sandi berhasil diperbarui. Silakan login dengan sandi baru.');
                go('../login.php');
            } else {
                $pesan = 'Token reset tidak valid atau sudah kedaluwarsa.';
                $tipe = 'danger';
                $step = 'request';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lupa Kata Sandi — Pangeran Gym</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100 auth-page">
  <div class="container my-auto py-5">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card card-pg shadow">
          <div class="card-body p-4">
            <h1 class="h5 fw-bold mb-1">Pemulihan Kata Sandi</h1>
            <p class="text-secondary small mb-3">
              <?= $step === 'reset' ? 'Masukkan kata sandi baru untuk akun Anda.' : 'Masukkan email akun Anda untuk membuat tautan reset.' ?>
            </p>

            <?php if ($pesan): ?>
              <div class="alert alert-<?= $tipe ?> small text-break"><?= e($pesan) ?></div>
            <?php endif; ?>

            <?php if ($step === 'reset'): ?>
              <form method="post">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="aksi" value="reset">
                <input type="hidden" name="email" value="<?= e($emailParam) ?>">
                <input type="hidden" name="token" value="<?= e($tokenParam) ?>">
                <div class="mb-3">
                  <label class="form-label small">Kata Sandi Baru (min. 8 karakter)</label>
                  <input type="password" name="password_baru" class="form-control" minlength="8" required>
                </div>
                <button type="submit" class="btn btn-pg w-100">Simpan Kata Sandi Baru</button>
              </form>
            <?php else: ?>
              <form method="post">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="aksi" value="request">
                <div class="mb-3">
                  <label class="form-label small">Email Terdaftar</label>
                  <input type="email" name="email" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-pg w-100">Buat Tautan Reset</button>
              </form>
            <?php endif; ?>

            <div class="text-center mt-3 small">
              <a href="../login.php" class="text-accent text-decoration-none">&larr; Kembali ke Login</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
