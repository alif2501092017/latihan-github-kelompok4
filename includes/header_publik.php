<?php
/**
 * Header halaman publik (Beranda pengunjung).
 * Pola sama dengan header_admin.php / header_member.php:
 *   $page_title diisi sebelum require, header ini membuka <html>…<main>.
 * Tidak memakai wajib_peran() karena halaman ini boleh dilihat siapa saja.
 */
require_once __DIR__ . '/../fungsi.php';

$u = user_login();
$page_title = $page_title ?? 'Beranda — Pangeran Gym';
$dashboardUrl = $u ? base_url($u['role'] === 'member' ? 'member/dashboard.php' : 'admin/dashboard.php') : '';
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Pangeran Gym — informasi, promo, fasilitas, dan paket membership pusat kebugaran.">
  <title><?= e($page_title) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= e(base_url('assets/style.css')) ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark navbar-pg sticky-top shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="<?= e(base_url('index.php')) ?>">
      <img src="<?= e(base_url('assets/img/logopangeran.png')) ?>" alt="Logo Pangeran Gym" height="40">
      <span>Pangeran Gym</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navLanding" aria-label="Buka menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navLanding">
      <ul class="navbar-nav mx-lg-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="#beranda">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="#informasi">Informasi &amp; Promo</a></li>
        <li class="nav-item"><a class="nav-link" href="#fasilitas">Fasilitas</a></li>
        <li class="nav-item"><a class="nav-link" href="#paket">Paket</a></li>
        <li class="nav-item"><a class="nav-link" href="#trainer">Trainer</a></li>
        <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
      </ul>
      <div class="d-flex gap-2">
        <?php if ($u): ?>
          <a href="<?= e($dashboardUrl) ?>" class="btn btn-pg btn-sm">Dashboard (<?= e($u['nama']) ?>)</a>
        <?php else: ?>
          <a href="<?= e(base_url('member/daftar.php')) ?>" class="btn btn-outline-light btn-sm">Daftar Member</a>
          <a href="<?= e(base_url('login.php')) ?>" class="btn btn-pg btn-sm">Login / Masuk</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<main class="flex-grow-1">
