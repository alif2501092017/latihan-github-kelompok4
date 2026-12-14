<?php

$page_title = 'Beranda — Pangeran Gym';
require_once __DIR__ . '/includes/header_admin.php';
function ambil_semua(mysqli $db, string $sql): array
{
  try {
    $r = $db->query($sql);
    return $r ? $r->fetch_all(MYSQLI_ASSOC) : [];
  } catch (mysqli_sql_exception $ex) {
    return [];
  }
}

$daftarInfo = ambil_semua($koneksi, "SELECT * FROM informasi ORDER BY tanggal DESC, id DESC LIMIT 6");
$daftarFas = ambil_semua($koneksi, "SELECT * FROM fasilitas ORDER BY id ASC");
$daftarPaket = ambil_semua($koneksi, "SELECT * FROM paket WHERE aktif = 1 ORDER BY durasi_bulan ASC");
$daftarTrainer = ambil_semua($koneksi, "SELECT * FROM personal_trainer ORDER BY id ASC");
$biayaDaftar = (float) get_pengaturan($koneksi, 'biaya_pendaftaran', '0');

function gambar_cadangan(string $folder, int $i, int $jumlah): string
{
  return base_url("assets/img/$folder/$folder-" . (($i % $jumlah) + 1) . '.jpg');
}

$linkDaftar = $u ? $dashboardUrl : base_url('member/daftar.php');
$linkPaket = $u ? base_url('member/pembayaran.php') : base_url('member/daftar.php');
?>

<section id="beranda" class="hero-pg">
  <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="6000">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"
        aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
    </div>
    <div class="carousel-inner">
      <div class="carousel-item active"
        style="background-image:url('<?= e(base_url('assets/img/hero/hero-1.jpg')) ?>')">
        <div class="container hero-caption">
          <div class="kicker">Pusat Kebugaran</div>
          <h1>Selamat datang di <strong>Pangeran Gym</strong></h1>
          <p>Peralatan lengkap, suasana nyaman, dan program membership fleksibel untuk mendukung target latihanmu.</p>
          <div class="d-flex gap-2 flex-wrap">
            <a href="#fasilitas" class="btn btn-pg px-4 py-2">Lihat Fasilitas</a>
            <a href="#paket" class="btn btn-outline-light px-4 py-2">Paket Membership</a>
          </div>
        </div>
      </div>
      <div class="carousel-item" style="background-image:url('<?= e(base_url('assets/img/hero/hero-2.jpg')) ?>')">
        <div class="container hero-caption">
          <div class="kicker">Portal Member</div>
          <h1>Latihan <strong>semangat</strong>, pendaftaran <strong>praktis</strong></h1>
          <p>Daftar online, bayar iuran, pantau masa aktif, dan terima pengingat jatuh tempo langsung dari akun member.
          </p>
          <div class="d-flex gap-2 flex-wrap">
            <?php if ($u): ?>
              <a href="<?= e($dashboardUrl) ?>" class="btn btn-pg px-4 py-2">Buka Dashboard</a>
            <?php else: ?>
              <a href="<?= e(base_url('member/daftar.php')) ?>" class="btn btn-pg px-4 py-2">Daftar Member Sekarang</a>
              <a href="<?= e(base_url('login.php')) ?>" class="btn btn-outline-light px-4 py-2">Masuk Akun</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="spad pb-0">
  <div class="container">
    <div class="section-title">
      <span>Kenapa Pangeran Gym?</span>
      <h2>Dorong batasmu lebih jauh</h2>
    </div>
    <div class="row">
      <div class="col-lg-3 col-sm-6">
        <div class="cs-item">
          <span class="icon flaticon-002-dumbell"></span>
          <h4>Peralatan Lengkap</h4>
          <p>Area fitness dengan alat beban dan mesin yang terawat.</p>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6">
        <div class="cs-item">
          <span class="icon flaticon-034-stationary-bike"></span>
          <h4>Fasilitas Nyaman</h4>
          <p>Ruang ganti dan loker pribadi untuk kenyamanan latihan.</p>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6">
        <div class="cs-item">
          <span class="icon flaticon-014-heart-beat"></span>
          <h4>Personal Trainer</h4>
          <p>Pelatih berpengalaman siap mendampingi program latihanmu.</p>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6">
        <div class="cs-item">
          <span class="icon fa fa-bell-o"></span>
          <h4>Pengingat Iuran</h4>
          <p>Notifikasi otomatis sebelum masa aktif membership berakhir.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===================== INFORMASI & PROMO ===================== -->
<section id="informasi" class="spad">
  <div class="container">
    <div class="section-title">
      <span>Kabar Terbaru</span>
      <h2>Informasi &amp; Promo</h2>
    </div>
    <div class="row g-4">
      <?php if ($daftarInfo): ?>
        <?php foreach ($daftarInfo as $i => $info): ?>
          <div class="col-md-6 col-lg-4">
            <article class="info-item">
              <div class="ii-pic">
                <img src="<?= !empty($info['gambar'])
                  ? e(base_url('uploads/informasi/' . $info['gambar']))
                  : e(gambar_cadangan('informasi', $i, 5)) ?>" alt="<?= e($info['judul']) ?>" loading="lazy">
                <span class="ii-date"><i
                    class="fa fa-calendar-o me-1"></i><?= e(date('d M Y', strtotime($info['tanggal']))) ?></span>
              </div>
              <div class="ii-text">
                <h5><?= e($info['judul']) ?></h5>
                <p><?= nl2br(e($info['isi'])) ?></p>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12">
          <div class="alert alert-secondary text-center">Belum ada informasi atau promo terbaru.</div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ===================== FASILITAS ===================== -->
<section id="fasilitas" class="spad pt-0">
  <div class="container">
    <div class="section-title">
      <span>Yang Kami Sediakan</span>
      <h2>Fasilitas Pangeran Gym</h2>
    </div>
    <div class="row">
      <?php if ($daftarFas): ?>
        <?php foreach ($daftarFas as $i => $fas): ?>
          <div class="col-md-6 col-lg-4">
            <div class="fas-item">
              <img src="<?= !empty($fas['gambar'])
                ? e(base_url('uploads/fasilitas/' . $fas['gambar']))
                : e(gambar_cadangan('fasilitas', $i, 5)) ?>" alt="<?= e($fas['nama']) ?>" loading="lazy">
              <div class="fi-text">
                <span>Fasilitas <?= sprintf('%02d', $i + 1) ?></span>
                <h5><?= e($fas['nama']) ?></h5>
                <p><?= e($fas['keterangan'] ?? '') ?></p>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12">
          <div class="alert alert-secondary text-center">Data fasilitas belum tersedia.</div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ===================== BANNER AJAKAN ===================== -->
<section class="banner-pg">
  <div class="container">
    <h2>Daftar sekarang, mulai latihan hari ini</h2>
    <div class="tips">
      Where health, beauty and fitness meet.
      <?php if ($biayaDaftar > 0): ?>
        Biaya pendaftaran satu kali <strong><?= e(rupiah($biayaDaftar)) ?></strong>.
      <?php endif; ?>
    </div>
    <a href="<?= e($linkDaftar) ?>" class="btn btn-pg btn-lg px-5"><?= $u ? 'Buka Dashboard' : 'Daftar Member' ?></a>
  </div>
</section>

<!-- ===================== PAKET MEMBERSHIP ===================== -->
<section id="paket" class="spad">
  <div class="container">
    <div class="section-title">
      <span>Pilihan Paket</span>
      <h2>Pilih paket membership</h2>
    </div>
    <div class="row justify-content-center g-4">
      <?php foreach ($daftarPaket as $pkt): ?>
        <div class="col-lg-4 col-md-6">
          <div class="ps-item">
            <h3><?= e($pkt['nama']) ?></h3>
            <div class="pi-price">
              <h2><?= e(rupiah($pkt['harga'])) ?></h2>
              <span>Durasi <?= (int) $pkt['durasi_bulan'] ?> bulan</span>
            </div>
            <ul>
              <li>Akses seluruh fasilitas gym</li>
              <li>Masa aktif <?= (int) $pkt['durasi_bulan'] ?> bulan</li>
              <li>Pengingat jatuh tempo otomatis</li>
              <li>Pembayaran online atau tunai di kasir</li>
            </ul>
            <a href="<?= e($linkPaket) ?>" class="btn btn-pg px-4">Pilih Paket</a>
          </div>
        </div>
      <?php endforeach; ?>
      <?php if (!$daftarPaket): ?>
        <div class="col-12">
          <div class="alert alert-secondary text-center">Paket membership belum tersedia.</div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ===================== PERSONAL TRAINER ===================== -->
<?php if ($daftarTrainer): ?>
  <section id="trainer" class="spad pt-0">
    <div class="container">
      <div class="section-title">
        <span>Tim Kami</span>
        <h2>Berlatih bersama ahlinya</h2>
      </div>
      <div class="row justify-content-center g-4">
        <?php foreach ($daftarTrainer as $i => $pt): ?>
          <div class="col-md-6 col-lg-4">
            <div class="ts-item">
              <img src="<?= !empty($pt['foto'])
                ? e(base_url('uploads/trainer/' . $pt['foto']))
                : e(gambar_cadangan('trainer', $i, 6)) ?>" alt="<?= e($pt['nama']) ?>" loading="lazy">
              <div class="ts-text">
                <h4><?= e($pt['nama']) ?></h4>
                <span>Personal Trainer</span>
                <?php if (!empty($pt['biodata'])): ?>
                  <p><?= e($pt['biodata']) ?></p><?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>

<?php
$footer_mode = 'lengkap';
require_once __DIR__ . '/includes/footer.php';
