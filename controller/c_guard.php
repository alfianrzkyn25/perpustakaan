<?php
// Gerbang akses. Panggil wajib_login('admin'|'user') di baris pertama halaman DAN controller
// yang bisa dibuka lewat URL: view hanya tampilan, controller-lah yang mengubah data.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Halaman privat tidak boleh disimpan cache, supaya tombol Back setelah logout tidak menampilkannya.
header('Cache-Control: no-store, no-cache, must-revalidate');

function url_login(): string {
    // Semua halaman & controller ada 1 level di bawah root app, jadi login = ../view/login.php
    return rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/') . '/view/login.php';
}

function wajib_login(string $role): void {
    if (empty($_SESSION['id_anggota']) || empty($_SESSION['role'])) {
        header('Location: ' . url_login() . '?status=harus_login');
        exit;
    }
    if ($_SESSION['role'] !== $role) {
        $home = $_SESSION['role'] === 'admin' ? 'dashboard.php' : 'dashboard_user.php';
        $base = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/') . '/view/' . $home;
        http_response_code(403);
        echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">'
           . '<title>Tidak ada akses</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>'
           . '<body class="bg-light"><main class="container py-5 text-center" style="max-width:520px">'
           . '<h1 class="h3 fw-bold">Anda tidak punya akses ke halaman ini</h1>'
           . '<p class="text-muted">Halaman ini khusus ' . ($role === 'admin' ? 'admin' : 'peminjam') . '. Akun Anda tidak bisa membukanya.</p>'
           . '<a class="btn btn-primary" href="' . htmlspecialchars($base) . '">Kembali ke dashboard</a></main></body></html>';
        exit;
    }
}

// Pesan hasil aksi: disimpan di session, ditampilkan sekali setelah redirect (cegah submit ganda saat refresh).
function flash(string $tipe, string $pesan): void {
    $_SESSION['flash'] = [$tipe, $pesan];
}

function tampil_flash(): void {
    if (empty($_SESSION['flash'])) {
        return;
    }
    [$tipe, $pesan] = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $ok = $tipe === 'ok';
    echo '<div class="alert alert-' . ($ok ? 'success' : 'danger') . ' alert-dismissible" role="' . ($ok ? 'status' : 'alert') . '">'
       . htmlspecialchars($pesan)
       . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pesan"></button></div>';
}

// Tanggal ala Indonesia: 28 Apr 2026
function tgl_id(string $tanggal): string {
    $bln = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($tanggal);
    return date('j', $t) . ' ' . $bln[(int)date('n', $t)] . ' ' . date('Y', $t);
}

function rupiah(int $n): string {
    return 'Rp ' . number_format($n, 0, ',', '.');
}

// Sampul buku. Tanpa foto, dibuat dari warna yang tetap untuk tiap buku (berdasarkan id) dan inisial judulnya.
// Judul dan penulis ditulis di teks sebelahnya, jadi sampul sengaja tidak mengulangnya (dekoratif, tidak dibacakan).
function cover_buku(array $b, string $kelas = ''): string {
    $foto = $b['foto'] ?? '';
    if ($foto !== '' && file_exists(__DIR__ . '/../assets/uploads/buku/' . $foto)) {
        return '<img src="../assets/uploads/buku/' . htmlspecialchars($foto) . '" alt="" class="cover cover-foto ' . $kelas . '">';
    }
    $abaikan = ['untuk', 'dan', 'dari', 'yang', 'the', 'of', 'ke', 'di'];
    $inisial = '';
    foreach (preg_split('/[^\p{L}\p{N}]+/u', $b['judul'], -1, PREG_SPLIT_NO_EMPTY) as $kata) {
        if (in_array(strtolower($kata), $abaikan, true)) { continue; }
        preg_match('/./u', $kata, $m);
        $inisial .= strtoupper($m[0]);
        if (strlen($inisial) >= 2) { break; }
    }
    return '<div class="cover cover-' . ((int)$b['id_buku'] % 8) . ' ' . $kelas . '" aria-hidden="true">'
         . '<span class="cover-inisial">' . htmlspecialchars($inisial) . '</span></div>';
}

// Label tenggat: sisa hari negatif = terlambat. Warna selalu ditemani teks.
function label_tenggat(int $sisa): string {
    if ($sisa < 0)   return '<span class="badge text-bg-danger">Terlambat ' . -$sisa . ' hari</span>';
    if ($sisa === 0) return '<span class="badge text-bg-warning">Jatuh tempo hari ini</span>';
    if ($sisa <= 2)  return '<span class="badge text-bg-warning">Sisa ' . $sisa . ' hari</span>';
    return '<span class="badge text-bg-primary">Sisa ' . $sisa . ' hari</span>';
}

// Alamat file di assets/ dengan versi dari isinya. Saat CSS berubah, alamatnya ikut berubah,
// jadi browser/CDN hosting tidak menampilkan HTML baru dengan CSS lama yang tersimpan di cache.
function aset(string $file): string {
    $path = __DIR__ . '/../assets/' . $file;
    return '../assets/' . $file . (is_file($path) ? '?v=' . substr(md5_file($path), 0, 8) : '');
}
