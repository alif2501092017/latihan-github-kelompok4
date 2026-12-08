<?php
require_once __DIR__ . '/../fungsi.php';

if ($u = user_login()) {
    go($u['role'] === 'member' ? 'dashboard.php' : '../admin/dashboard.php');
}

$err = '';
$nama = $hp = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $nama  = trim($_POST['nama'] ?? '');
    $hp    = trim($_POST['hp'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass  = $_POST['password'] ?? '';

    if ($nama === '' || mb_strlen($nama) > 100) {
        $err = 'Nama wajib diisi (maksimal 100 karakter).';
    } elseif (!preg_match('/^[0-9+\- ]{8,20}$/', $hp)) {
        $err = 'No. HP tidak valid (8-20 digit).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
        $err = 'Format email tidak valid.';
    } elseif (strlen($pass) < 8) {
        $err = 'Password minimal 8 karakter.';
    } else {
        try {
            $koneksi->begin_transaction();

            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $st = $koneksi->prepare("INSERT INTO users (nama, email, no_hp, password, role) VALUES (?, ?, ?, ?, 'member')");
            $st->bind_param('ssss', $nama, $email, $hp, $hash);
            $st->execute();
            $uid = $koneksi->insert_id;

            $no = 'PG' . date('ym') . str_pad((string) $uid, 5, '0', STR_PAD_LEFT);
            $m = $koneksi->prepare("INSERT INTO members (user_id, no_member, status, tanggal_daftar) VALUES (?, ?, 'menunggu', CURDATE())");
            $m->bind_param('is', $uid, $no);
            $m->execute();

            $koneksi->commit();

            masuk(['id' => $uid, 'nama' => $nama, 'role' => 'member']);
            go('pembayaran.php?pertama=1');
        } catch (mysqli_sql_exception $ex) {
            $koneksi->rollback();
            $err = $ex->getCode() === 1062
                ? 'Email sudah terdaftar. Silakan login.'
                : 'Pendaftaran gagal. Silakan coba lagi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Member — Pangeran Gym</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100 auth-page">
  <div class="container my-auto py-5">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="card card-pg shadow-lg">
          <div class="card-body p-4">
            <div class="text-center mb-4">
              <img src="../assets/img/logopangeran.png" alt="Logo Pangeran Gym" class="img-fluid mb-3" style="max-height: 80px;">
              <h1 class="h4 fw-bold mb-1">Daftar Member Baru</h1>
              <p class="text-secondary small mb-0">Lengkapi data diri untuk membuat akun Pangeran Gym</p>
            </div>

            <?php if ($err): ?>
              <div class="alert alert-danger py-2 small"><?= e($err) ?></div>
            <?php endif; ?>

            <form method="post" autocomplete="off">
              <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

              <div class="mb-3">
                <label for="nama" class="form-label small fw-semibold">Nama Lengkap</label>
                <input id="nama" type="text" name="nama" class="form-control" maxlength="100" required value="<?= e($nama) ?>">
              </div>

              <div class="mb-3">
                <label for="hp" class="form-label small fw-semibold">No. HP / WhatsApp</label>
                <input id="hp" type="text" name="hp" class="form-control" maxlength="20" placeholder="08xxxxxxxxxx" required value="<?= e($hp) ?>">
              </div>

              <div class="mb-3">
                <label for="email" class="form-label small fw-semibold">Email</label>
                <input id="email" type="email" name="email" class="form-control" maxlength="120" required value="<?= e($email) ?>">
              </div>

              <div class="mb-3">
                <label for="password" class="form-label small fw-semibold">Kata Sandi (min. 8 karakter)</label>
                <input id="password" type="password" name="password" class="form-control" minlength="8" required>
              </div>

              <button class="btn btn-pg w-100 py-2 mt-2" type="submit">Daftar &amp; Lanjut Bayar</button>
            </form>

            <hr class="my-4 border-secondary">

            <div class="text-center small">
              <p class="mb-2">Sudah punya akun? <a href="../login.php" class="text-accent fw-semibold text-decoration-none">Login di sini</a></p>
              <a href="../index.php" class="text-secondary text-decoration-none">&larr; Kembali ke Beranda</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
