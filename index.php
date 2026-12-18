<?php
require_once __DIR__ . '/models/m_path.php';
// Pintu masuk: belum login -> login, admin -> dashboard admin, peminjam -> dashboard peminjam.
session_start();
if (empty($_SESSION['id_anggota']) || empty($_SESSION['role'])) {
    $tujuan = app_url('view/login.php');
} else {
    $tujuan = $_SESSION['role'] === 'admin' ? app_url('view/dashboard.php') : app_url('view/dashboard_user.php');
}
header('Location: ' . $tujuan);
exit;
