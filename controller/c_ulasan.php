<?php
// Fitur rating & ulasan pada halaman Detail Buku (peminjam).
// Di-include SEBELUM ada output HTML, supaya redirect setelah kirim ulasan bisa berjalan.

include_once __DIR__ . '/c_guard.php';
include_once __DIR__ . '/../models/m_koneksi.php';

// Ringkasan rating satu buku: ['rata' => float, 'jumlah' => int]
function ringkasan_rating(mysqli $conn, int $id_buku): array {
    $st = $conn->prepare('SELECT AVG(rating) AS rata, COUNT(*) AS jumlah FROM ulasan WHERE id_buku = ?');
    $st->bind_param('i', $id_buku);
    $st->execute();
    $row = $st->get_result()->fetch_assoc();
    return ['rata' => (float)($row['rata'] ?? 0), 'jumlah' => (int)($row['jumlah'] ?? 0)];
}

// Daftar ulasan satu buku, terbaru dulu, lengkap dengan nama penulis ulasan.
function daftar_ulasan(mysqli $conn, int $id_buku): mysqli_result {
    $st = $conn->prepare(
        'SELECT u.rating, u.komentar, u.dibuat_pada, u.id_anggota, a.username
         FROM ulasan u JOIN anggota a ON a.id_anggota = u.id_anggota
         WHERE u.id_buku = ? ORDER BY u.dibuat_pada DESC'
    );
    $st->bind_param('i', $id_buku);
    $st->execute();
    return $st->get_result();
}

// Ulasan milik anggota yang sedang login untuk buku ini (null jika belum pernah mengulas).
function ulasan_milik_saya(mysqli $conn, int $id_buku, int $id_anggota): ?array {
    $st = $conn->prepare('SELECT rating, komentar FROM ulasan WHERE id_buku = ? AND id_anggota = ?');
    $st->bind_param('ii', $id_buku, $id_anggota);
    $st->execute();
    $row = $st->get_result()->fetch_assoc();
    return $row ?: null;
}

$pesan_ulasan = null; // ['sukses'|'gagal', pesan]

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_ulasan'])) {
    wajib_login('user');

    $id_buku   = (int)($_POST['id_buku'] ?? 0);
    $rating    = (int)($_POST['rating'] ?? 0);
    $komentar  = trim($_POST['komentar'] ?? '');
    $id_anggota = (int)$_SESSION['id_anggota'];

    if ($id_buku < 1 || $rating < 1 || $rating > 5) {
        $pesan_ulasan = ['gagal', 'Pilih rating bintang (1-5) terlebih dahulu.'];
    } else {
        $st = $conn->prepare(
            'INSERT INTO ulasan (id_buku, id_anggota, rating, komentar) VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE rating = VALUES(rating), komentar = VALUES(komentar)'
        );
        $st->bind_param('iiis', $id_buku, $id_anggota, $rating, $komentar);

        if ($st->execute()) {
            flash('ok', 'Terima kasih, rating dan ulasan Anda tersimpan.');
            header('Location: detail_buku_user.php?id=' . $id_buku);
            exit();
        }
        $pesan_ulasan = ['gagal', 'Gagal menyimpan ulasan: ' . $conn->error];
    }
}
?>
