<?php
include_once __DIR__ . '/../controller/c_guard.php';
wajib_login('user');
include_once __DIR__ . '/../models/m_koneksi.php';

$id_user_login = (int)$_SESSION['id_anggota'];

$tglSekarang = date('Y-m-d');

// 1. Hitung Total Stok Buku yang pernah/sedang dipinjam oleh user ini
$qTotalKoleksiUser = $conn->query("SELECT COUNT(id_buku) as total FROM peminjaman 
                                   WHERE id_anggota = '$id_user_login'");
$totalKoleksiUser = $qTotalKoleksiUser->fetch_assoc()['total'] ?? 0;

// 2. Hitung Peminjaman yang Sedang Dipinjam (status 'dipinjam') oleh user ini
$qPinjamAktif = $conn->query("SELECT COUNT(*) as total FROM peminjaman 
                             WHERE status = 'dipinjam' AND id_anggota = '$id_user_login'");
$pinjamAktif = $qPinjamAktif->fetch_assoc()['total'] ?? 0;

// 3. Hitung Jumlah Terlambat milik user ini (status 'dipinjam' & melewati jatuh tempo)
$qTerlambat = $conn->query("SELECT COUNT(*) as total FROM peminjaman 
                            WHERE status = 'dipinjam' 
                            AND tanggal_jatuh_tempo < '$tglSekarang' 
                            AND id_anggota = '$id_user_login'");
$totalTerlambat = $qTerlambat->fetch_assoc()['total'] ?? 0;

// 4. Hitung Total Denda yang sudah dibayar (Lunas) oleh user ini
$qDendaLunas = $conn->query("SELECT SUM(total_denda) as total FROM denda 
                             WHERE status_pembayaran = 'lunas' 
                             AND id_anggota = '$id_user_login'");
$dendaLunas = $qDendaLunas->fetch_assoc()['total'] ?? 0;


// 5. Buku yang sedang dipinjam (maks. 5, tenggat terdekat dulu) dan denda yang belum dibayar
$st = $conn->prepare("SELECT b.judul, b.id_buku, p.tanggal_jatuh_tempo, DATEDIFF(p.tanggal_jatuh_tempo, CURDATE()) AS sisa
                      FROM peminjaman p JOIN buku b ON b.id_buku = p.id_buku
                      WHERE p.id_anggota = ? AND p.status = 'dipinjam'
                      ORDER BY p.tanggal_jatuh_tempo ASC LIMIT 5");
$st->bind_param('i', $id_user_login);
$st->execute();
$dipinjamSekarang = $st->get_result()->fetch_all(MYSQLI_ASSOC);

$st = $conn->prepare("SELECT COALESCE(SUM(total_denda), 0) FROM denda WHERE id_anggota = ? AND status_pembayaran = 'belum_bayar'");
$st->bind_param('i', $id_user_login);
$st->execute();
$dendaBelumBayar = (int)$st->get_result()->fetch_row()[0];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Perpus - Dashboard Personal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= htmlspecialchars(app_url('assets/style.css'), ENT_QUOTES, 'UTF-8'); ?>?v=20261218">
</head>
<body>

<?php $nav_aktif = 'dashboard'; include __DIR__ . '/partials/navbar.php'; ?>

<main class="py-4">
<div class="container">
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-1">Halo, <?= htmlspecialchars($_SESSION['user']); ?>!</h1>
        <p class="text-muted mb-0">Selamat datang kembali. Berikut ringkasan aktivitas peminjaman Anda.</p>
    </div>

    <?php if ($totalTerlambat > 0): ?>
        <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-2" role="status">
            <span><strong><?= $totalTerlambat; ?> buku terlambat dikembalikan.</strong> Denda bertambah setiap hari.</span>
            <a href="peminjaman_user.php?tampil=aktif" class="btn btn-sm btn-warning fw-bold">Lihat peminjaman</a>
        </div>
    <?php endif; ?>
    <?php if ($dendaBelumBayar > 0): ?>
        <div class="alert alert-danger d-flex flex-wrap justify-content-between align-items-center gap-2" role="status">
            <span>Denda belum dibayar: <strong><?= rupiah($dendaBelumBayar); ?></strong></span>
            <a href="denda_user.php" class="btn btn-sm btn-danger fw-bold">Bayar denda</a>
        </div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <a href="peminjaman_user.php" class="stat stat-biru">
                <div class="stat-label">Total pinjam</div>
                <div class="stat-nilai"><?= $totalKoleksiUser; ?></div>
                <div class="stat-info">buku sepanjang waktu</div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="peminjaman_user.php?tampil=aktif" class="stat stat-biru">
                <div class="stat-label">Sedang dipinjam</div>
                <div class="stat-nilai"><?= $pinjamAktif; ?></div>
                <div class="stat-info">buku di tangan Anda</div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="peminjaman_user.php?tampil=aktif" class="stat <?= $totalTerlambat > 0 ? 'stat-kuning' : 'stat-hijau'; ?>">
                <div class="stat-label">Terlambat</div>
                <div class="stat-nilai"><?= $totalTerlambat; ?></div>
                <div class="stat-info"><?= $totalTerlambat > 0 ? 'segera kembalikan' : 'semua tepat waktu'; ?></div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="denda_user.php" class="stat stat-hijau">
                <div class="stat-label">Denda terbayar</div>
                <div class="stat-nilai fs-4"><?= rupiah((int)$dendaLunas); ?></div>
                <div class="stat-info">sudah lunas</div>
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 fw-bold mb-0">Sedang Anda pinjam</h2>
            <?php if ($pinjamAktif > 5): ?><a href="peminjaman_user.php?tampil=aktif" class="small">Lihat semua (<?= $pinjamAktif; ?>)</a><?php endif; ?>
        </div>
        <?php if ($dipinjamSekarang): ?>
            <ul class="list-group list-group-flush">
                <?php foreach ($dipinjamSekarang as $b): ?>
                    <li class="list-group-item px-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <a class="fw-semibold text-decoration-none" href="detail_buku_user.php?id=<?= $b['id_buku']; ?>"><?= htmlspecialchars($b['judul']); ?></a>
                            <div class="small text-muted">Tenggat <?= tgl_id($b['tanggal_jatuh_tempo']); ?></div>
                        </div>
                        <?= label_tenggat((int)$b['sisa']); ?>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p class="small text-muted mt-3 mb-0">Untuk mengembalikan, buka <a href="peminjaman_user.php?tampil=aktif">Peminjaman</a> lalu klik Kembalikan.</p>
        <?php else: ?>
            <div class="text-center py-4">
                <p class="mb-3">Tidak ada buku yang sedang Anda pinjam.</p>
                <a href="daftar_buku_user.php" class="btn btn-primary">Cari buku</a>
            </div>
        <?php endif; ?>
    </div>
</div>
</main>

<footer class="py-4 bg-white border-top mt-5">
    <div class="container text-center">
        <span class="text-muted small">&copy; <?= date('Y'); ?> E-Perpus Digital - Personal Dashboard</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>