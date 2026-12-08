<?php
$page_title = 'Pembayaran Iuran — Pangeran Gym';
require_once __DIR__ . '/../includes/header_member.php';

$uid = user()['id'];
$stMem = $koneksi->prepare("SELECT * FROM members WHERE user_id = ? LIMIT 1");
$stMem->bind_param('i', $uid);
$stMem->execute();
$member = $stMem->get_result()->fetch_assoc();

if (!$member) {
    flash('error', 'Data keanggotaan tidak ditemukan.');
    go('dashboard.php');
}

// Cek apakah sudah pernah melakukan pembayaran yang disetujui
$cekPertama = $koneksi->prepare("SELECT COUNT(*) c FROM pembayaran WHERE member_id = ? AND status = 'disetujui'");
$cekPertama->bind_param('i', $member['id']);
$cekPertama->execute();
$sudahPernah = (int) ($cekPertama->get_result()->fetch_assoc()['c'] ?? 0) > 0;
$pertama = isset($_GET['pertama']) || !$sudahPernah;

$biayaDaftar = $pertama ? (float) get_pengaturan($koneksi, 'biaya_pendaftaran', '50000') : 0.0;
$pakets = $koneksi->query("SELECT * FROM paket WHERE aktif = 1 ORDER BY durasi_bulan ASC");
$metodes = $koneksi->query("SELECT * FROM metode_pembayaran WHERE aktif = 1 AND tipe != 'tunai' ORDER BY id ASC");

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    try {
        $paketId  = (int) ($_POST['paket_id'] ?? 0);
        $metodeId = (int) ($_POST['metode_id'] ?? 0);

        $stP = $koneksi->prepare("SELECT * FROM paket WHERE id = ? AND aktif = 1 LIMIT 1");
        $stP->bind_param('i', $paketId);
        $stP->execute();
        $pkt = $stP->get_result()->fetch_assoc();

        if (!$pkt) {
            throw new RuntimeException('Silakan pilih paket membership yang valid.');
        }

        $bukti = upload_file('bukti', 'bukti');
        if (!$bukti) {
            throw new RuntimeException('Bukti pembayaran wajib diunggah (JPG/PNG/WEBP, maks. 3 MB).');
        }

        $jenis = $pertama ? 'pertama' : 'bulanan';
        $mulai = (!empty($member['aktif_sampai']) && $member['aktif_sampai'] >= date('Y-m-d'))
            ? date('Y-m-d', strtotime($member['aktif_sampai'] . ' +1 day'))
            : date('Y-m-d');
        $akhir = date('Y-m-d', strtotime($mulai . ' +' . (int) $pkt['durasi_bulan'] . ' months'));

        $jumlah = (float) $pkt['harga'];
        $total  = $jumlah + $biayaDaftar;

        $ins = $koneksi->prepare(
            "INSERT INTO pembayaran
             (member_id, paket_id, metode_id, jenis, periode_mulai, periode_akhir, biaya_pendaftaran, jumlah, total, bukti_transfer, status, jatuh_tempo, dibuat_oleh)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'menunggu', ?, ?)"
        );
        $ins->bind_param(
            'iiisssdddssi',
            $member['id'],
            $paketId,
            $metodeId,
            $jenis,
            $mulai,
            $akhir,
            $biayaDaftar,
            $jumlah,
            $total,
            $bukti,
            $akhir,
            $uid
        );
        $ins->execute();

        flash('success', 'Pembayaran berhasil dikirim dan sedang menunggu verifikasi admin.');
        go('dashboard.php');
    } catch (Throwable $e) {
        $err = $e->getMessage();
    }
}
?>
<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="card card-pg">
      <div class="card-header fw-bold">
        <?= $pertama ? 'Pembayaran Pertama & Aktivasi Member' : 'Perpanjangan Membership' ?>
      </div>
      <div class="card-body">
        <?php if ($pertama): ?>
          <div class="alert alert-info small">
            Pendaftaran member baru dikenakan biaya administrasi pertama sebesar <strong><?= rupiah($biayaDaftar) ?></strong> di luar harga paket.
          </div>
        <?php endif; ?>

        <?php if ($err): ?>
          <div class="alert alert-danger small"><?= e($err) ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

          <div class="mb-3">
            <label class="form-label small fw-semibold">Pilih Paket Membership</label>
            <select name="paket_id" class="form-select" required>
              <?php while ($p = $pakets->fetch_assoc()): ?>
                <option value="<?= (int) $p['id'] ?>">
                  <?= e($p['nama']) ?> — <?= rupiah($p['harga']) ?> (Total: <?= rupiah($p['harga'] + $biayaDaftar) ?>)
                </option>
              <?php endwhile; ?>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Metode Pembayaran</label>
            <select name="metode_id" class="form-select" required>
              <?php while ($mp = $metodes->fetch_assoc()): ?>
                <option value="<?= (int) $mp['id'] ?>">
                  <?= e($mp['nama']) ?> <?= $mp['no_rekening'] ? '(' . e($mp['no_rekening']) . ' a.n ' . e($mp['atas_nama']) . ')' : '' ?>
                </option>
              <?php endwhile; ?>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Unggah Bukti Pembayaran (JPG/PNG/WEBP, maks. 3 MB)</label>
            <input type="file" name="bukti" class="form-control" accept="image/*" required>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-pg">Kirim Pembayaran</button>
            <a href="dashboard.php" class="btn btn-outline-light">Kembali</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>