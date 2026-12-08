<?php
require_once __DIR__ . '/../../fungsi.php';
wajib_peran(['admin', 'kasir'], base_url('login.php'));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int) ($_POST['id'] ?? 0);

    $st = $koneksi->prepare("SELECT gambar FROM fasilitas WHERE id = ?");
    $st->bind_param('i', $id);
    $st->execute();
    $row = $st->get_result()->fetch_assoc();

    if ($row && !empty($row['gambar'])) {
        $path = __DIR__ . '/../../uploads/fasilitas/' . $row['gambar'];
        if (file_exists($path)) {
            unlink($path);
        }
    }

    $del = $koneksi->prepare("DELETE FROM fasilitas WHERE id = ?");
    $del->bind_param('i', $id);
    if ($del->execute()) {
        flash('success', 'Fasilitas berhasil dihapus.');
    } else {
        flash('error', 'Gagal menghapus fasilitas.');
    }
}
go('index.php');
