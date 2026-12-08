<?php
require_once __DIR__ . '/../fungsi.php';
wajib_peran(['admin', 'kasir'], base_url('login.php'));

$u = user_login();
$page_title = $page_title ?? 'Panel Admin — Pangeran Gym';
$cur = $_SERVER['SCRIPT_NAME'] ?? '';
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($page_title) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= e(base_url('assets/style.css')) ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark navbar-pg sticky-top shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="<?= e(base_url('admin/dashboard.php')) ?>">
      <img src="<?= e(base_url('assets/img/logopangeran.png')) ?>" alt="Logo" height="34" class="rounded">
      <span>Pangeran Gym <span class="badge badge-accent ms-1"><?= e(strtoupper($u['role'])) ?></span></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navAdmin">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navAdmin">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link <?= str_contains($cur, '/admin/dashboard.php') ? 'active fw-semibold' : '' ?>" href="<?= e(base_url('admin/dashboard.php')) ?>">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= str_contains($cur, '/admin/member/') ? 'active fw-semibold' : '' ?>" href="<?= e(base_url('admin/member/index.php')) ?>">Member</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= str_contains($cur, '/admin/pembayaran/') ? 'active fw-semibold' : '' ?>" href="<?= e(base_url('admin/pembayaran/index.php')) ?>">Pembayaran</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= str_contains($cur, '/admin/fasilitas/') ? 'active fw-semibold' : '' ?>" href="<?= e(base_url('admin/fasilitas/index.php')) ?>">Fasilitas</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= str_contains($cur, '/admin/informasi/') ? 'active fw-semibold' : '' ?>" href="<?= e(base_url('admin/informasi/index.php')) ?>">Informasi</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= str_contains($cur, '/admin/pengingat/') ? 'active fw-semibold' : '' ?>" href="<?= e(base_url('admin/pengingat/index.php')) ?>">Pengingat</a>
        </li>
      </ul>
      <div class="d-flex align-items-center gap-2">
        <a href="<?= e(base_url('index.php')) ?>" class="btn btn-outline-light btn-sm">Beranda</a>
        <form method="post" action="<?= e(base_url('logout.php')) ?>" class="m-0">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <button type="submit" class="btn btn-pg btn-sm">Keluar (<?= e($u['nama']) ?>)</button>
        </form>
      </div>
    </div>
  </div>
</nav>
<main class="container my-4 flex-grow-1">
<?php if ($msg = flash('success')): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <?= e($msg) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>
<?php if ($err = flash('error')): ?>
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?= e($err) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>
