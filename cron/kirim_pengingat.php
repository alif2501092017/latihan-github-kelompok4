<?php
require_once __DIR__ . '/../fungsi.php';

$cfg = $koneksi->query("SELECT * FROM pengaturan_pengingat WHERE id = 1")->fetch_assoc();
$jt  = $koneksi->query("SELECT * FROM v_member_jatuh_tempo");
$terkirim = 0;

if ($cfg && $jt) {
    while ($m = $jt->fetch_assoc()) {
        $sisa = (int) $m['sisa_hari'];
        $tipe = null;
        if ($sisa === 7 && !empty($cfg['kirim_h7'])) $tipe = 'pengingat_h7';
        elseif ($sisa === 3 && !empty($cfg['kirim_h3'])) $tipe = 'pengingat_h3';
        elseif ($sisa <= 1 && !empty($cfg['kirim_h1'])) $tipe = 'pengingat_h1';

        if ($tipe) {
            $pesan = str_replace(
                ['{nama}', '{tanggal}'],
                [$m['nama'], $m['aktif_sampai']],
                $cfg['template_pesan']
            );
            $judul = 'Pengingat Masa Aktif Membership (' . strtoupper(str_replace('pengingat_', 'H-', $tipe)) . ')';
            $ins = $koneksi->prepare(
                "INSERT IGNORE INTO notifikasi (member_id, tipe, kanal, jatuh_tempo, judul, isi, status_kirim, dikirim_pada)
                 VALUES (?, ?, 'aplikasi', ?, ?, ?, 'terkirim', NOW())"
            );
            $ins->bind_param('issss', $m['member_id'], $tipe, $m['aktif_sampai'], $judul, $pesan);
            $ins->execute();
            if ($ins->affected_rows > 0) {
                $terkirim++;
            }
        }
    }
}

if (isset($_GET['manual'])) {
    flash('success', "Proses pengingat selesai. {$terkirim} notifikasi baru dikirim.");
    go('../admin/pengingat/index.php');
}

echo "Pengingat selesai dijalankan (" . date('Y-m-d H:i:s') . "). Terkirim: {$terkirim}\n";
