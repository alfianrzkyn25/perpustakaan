<?php
require_once __DIR__ . '/../models/m_path.php';
session_start();

// Cek apakah aksi logout
if (isset($_GET['aksi']) && $_GET['aksi'] == 'logout') {

    // Hapus session
    session_unset();
    session_destroy();

    // Redirect
    header('Location: ' . app_url('view/login.php') . '?status=logout_sukses');
    exit();
}

// fallback 
header('Location: ' . app_url('view/login.php'));
exit();
?>