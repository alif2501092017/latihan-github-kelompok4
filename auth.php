<?php
// Mencegah browser menyimpan halaman yang membutuhkan login
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

// Penjaga halaman
if (!isset($_SESSION['users'])) {
    redirect('login.php', 'warning', 'Silakan login terlebih dahulu.');
}
?>