<?php
/**
 * Footer bersama.
 *   $footer_mode = 'ringkas' (default)  → admin, member, login, daftar
 *   $footer_mode = 'lengkap'            → Beranda (index.php)
 * Semua halaman lama cukup tetap memanggil require_once footer.php.
 */
$footer_mode = $footer_mode ?? 'ringkas';
$_cs_hp  = '082279974645';
$_cs_wa  = 'https://wa.me/6282279974645';
$_u_foot = function_exists('user_login') ? user_login() : null;
?>
</main>
<?php if ($footer_mode === 'lengkap'): ?>
<div class="gettouch-section" id="kontak">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-4">
        <div class="gt-text">
          <i class="fa fa-whatsapp"></i>
          <p><a href="<?= e($_cs_wa) ?>" target="_blank" rel="noopener">Chat WhatsApp CS</a><br><?= e($_cs_hp) ?></p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="gt-text">
          <i class="fa fa-user-plus"></i>
          <p><a href="<?= e(base_url('member/daftar.php')) ?>">Daftar member baru</a><br>Isi data, bayar, tunggu verifikasi</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="gt-text">
          <i class="fa fa-sign-in"></i>
          <p><a href="<?= e(base_url('login.php')) ?>">Masuk ke akun</a><br>Admin, kasir &amp; member</p>
        </div>
      </div>
    </div>
  </div>
</div>

<section class="footer-section">
  <div class="container">
    <div class="row">
      <div class="col-lg-5 mb-4">
        <div class="fs-about">
          <img src="<?= e(base_url('assets/img/logopangeran.png')) ?>" alt="Logo Pangeran Gym">
          <p>Pusat kebugaran dengan peralatan lengkap, suasana nyaman, dan program membership yang fleksibel.</p>
        </div>
      </div>
      <div class="col-6 col-lg-3 mb-4">
        <h4>Jelajahi</h4>
        <ul>
          <li><a href="#informasi">Informasi &amp; Promo</a></li>
          <li><a href="#fasilitas">Fasilitas</a></li>
          <li><a href="#paket">Paket Membership</a></li>
          <li><a href="#trainer">Personal Trainer</a></li>
        </ul>
      </div>
      <div class="col-6 col-lg-4 mb-4">
        <h4>Akun</h4>
        <ul>
          <?php if ($_u_foot): ?>
            <li><a href="<?= e(base_url($_u_foot['role'] === 'member' ? 'member/dashboard.php' : 'admin/dashboard.php')) ?>">Dashboard</a></li>
          <?php else: ?>
            <li><a href="<?= e(base_url('login.php')) ?>">Login</a></li>
            <li><a href="<?= e(base_url('member/daftar.php')) ?>">Daftar Member</a></li>
            <li><a href="<?= e(base_url('member/lupa_sandi.php')) ?>">Lupa Kata Sandi</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
    <div class="copyright-text">
      &copy; <?= date('Y') ?> Pangeran Gym. Pusat Kebugaran &amp; Fitness.
      Tampilan mengadaptasi template <a href="https://colorlib.com" target="_blank" rel="noopener">Gym oleh Colorlib</a> (CC BY 3.0).
    </div>
  </div>
</section>
<?php else: ?>
<footer class="footer-pg py-3 mt-auto">
  <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center small gap-2">
    <span>&copy; <?= date('Y') ?> Pangeran Gym. Pusat Kebugaran &amp; Fitness.</span>
    <span>Butuh bantuan? Hubungi CS: <strong class="text-accent"><?= e($_cs_hp) ?></strong></span>
  </div>
</footer>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
