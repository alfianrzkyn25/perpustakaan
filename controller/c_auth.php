<?php
require_once __DIR__ . '/../models/m_path.php';
session_start();
include_once __DIR__ . '/../models/m_login.php';
include_once __DIR__ . '/../models/m_koneksi.php';
// Pastikan $conn sudah di-include di sini atau dari file koneksi

$user = new m_login();
$loginUrlJs = json_encode(app_url('view/login.php'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);

try {
    // ================= REGISTER =================
    if (isset($_POST['register'])) {
        $reg_username = trim($_POST['register_username']);
        $reg_email    = trim($_POST['register_email']);
        $reg_password = $_POST['register_password'];

        if ($reg_username === '' || $reg_email === '' || $reg_password === '') {
            echo "<script>alert('Semua kolom registrasi wajib diisi!'); window.location.href=" . $loginUrlJs . ";</script>";
            exit();
        }

        $usernameEsc = mysqli_real_escape_string($conn, $reg_username);
        $emailEsc    = mysqli_real_escape_string($conn, $reg_email);

        $cek = mysqli_query($conn, "SELECT id_anggota FROM anggota WHERE username = '$usernameEsc' OR email = '$emailEsc'");

        if (mysqli_num_rows($cek) > 0) {
            echo "<script>alert('Username atau email sudah digunakan!'); window.location.href=" . $loginUrlJs . ";</script>";
            exit();
        }

        $passwordHash = password_hash($reg_password, PASSWORD_DEFAULT);
        // nis wajib diisi & unik di database, form register tidak menyediakannya
        // jadi kita buat placeholder unik otomatis
        $nisPlaceholder = 'REG' . time() . rand(10, 99);

        $sqlRegister = "INSERT INTO anggota (username, nis, kelas, alamat, email, telepon, password, role)
                        VALUES ('$usernameEsc', '$nisPlaceholder', '-', '-', '$emailEsc', '-', '$passwordHash', 'user')";

        if (mysqli_query($conn, $sqlRegister)) {
            echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location.href=" . $loginUrlJs . ";</script>";
        } else {
            $pesanError = 'Registrasi gagal: ' . mysqli_error($conn);
            echo '<script>alert(' . json_encode($pesanError, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) . '); window.location.href=' . $loginUrlJs . ';</script>';
        }
        exit();
    }

    // ================= LOGIN =================
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (isset($_POST['login'])) {
        $result = $user->login_user($username, $password, $conn);

        if ($result) {
            // Simpan data ke session biar gak ilang pas pindah halaman
            session_regenerate_id(true);
            $_SESSION['user'] = $result['username'];
            $_SESSION['role'] = $result['role'];
            $_SESSION['id_anggota'] = $result['id_anggota'];

            if ($result['role'] === 'admin') {
                header('Location: ' . app_url('view/dashboard.php'));
            } elseif ($result['role'] === 'user') {
                header('Location: ' . app_url('view/dashboard_user.php'));
            } else {
                echo "<script>alert('Username atau Password Salah!'); window.location.href=" . $loginUrlJs . ";</script>";
            }
            exit(); 
        } else {
          echo "<script>alert('Username atau Password Salah!'); window.location.href=" . $loginUrlJs . ";</script>";
        }
    }
} catch (Exception $te) {
    echo "Error: " . $te->getMessage();
}
?>