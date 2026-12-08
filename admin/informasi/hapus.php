<?php
require_once __DIR__ . '/../../fungsi.php';
wajib_peran(['admin', 'kasir'], base_url('login.php'));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int) ($_POST['id'] ?? 0);

    $st = $koneksi->prepare("SELECT gambar FROM informasi WHERE id = ?");
    $st->bind_param('i', $id);
    $st->execute();
    $data = $st->get_result()->fetch_assoc();

    if ($data && !empty($data['gambar'])) {
        $path = __DIR__ . '/../../uploads/informasi/' . $data['gambar'];
        if (file_exists($path)) {
            unlink($path);
        }
    }

    $del = $koneksi->prepare("DELETE FROM informasi WHERE id = ?");
    $del->bind_param('i', $id);
    if ($del->execute()) {
        flash('success', 'Informasi berhasil dihapus.');
    } else {
        flash('error', 'Gagal menghapus informasi.');
    }
}
go('index.php');
