<?php
include_once __DIR__ . '/../controller/c_guard.php';
wajib_login('admin');
include_once __DIR__ . '/../models/m_koneksi.php';

// 1. Hitung Total Koleksi Buku (SUM stok)
$qTotalBuku = $conn->query("SELECT COUNT(*) AS judul, COALESCE(SUM(stok), 0) AS eksemplar FROM buku")->fetch_assoc();
$totalJudul = (int)$qTotalBuku['judul'];
$totalBuku  = (int)$qTotalBuku['eksemplar'];

// 2. Hitung Peminjaman yang Sedang Dipinjam (status 'dipinjam')
$qPinjamAktif = $conn->query("SELECT COUNT(*) as total FROM peminjaman WHERE status = 'dipinjam'");
$pinjamAktif = $qPinjamAktif->fetch_assoc()['total'] ?? 0;

// 3. Hitung Jumlah Terlambat (status 'dipinjam' dan melewati jatuh tempo hari ini)
$tglSekarang = date('Y-m-d');
$qTerlambat = $conn->query("SELECT COUNT(*) as total FROM peminjaman WHERE status = 'dipinjam' AND tanggal_jatuh_tempo < '$tglSekarang'");
$totalTerlambat = $qTerlambat->fetch_assoc()['total'] ?? 0;

// 4. Hitung Total Denda Masuk (status 'lunas')
$qDendaMasuk = $conn->query("SELECT SUM(total_denda) as total FROM denda WHERE status_pembayaran = 'lunas'");
$dendaMasuk = $qDendaMasuk->fetch_assoc()['total'] ?? 0;

// 5. Ambil data Peminjaman Terakhir untuk Tabel
$qRecent = "SELECT a.username, b.judul, p.tanggal_pinjam, p.tanggal_jatuh_tempo, p.status 
            FROM peminjaman p
            JOIN anggota a ON p.id_anggota = a.id_anggota
            JOIN buku b ON p.id_buku = b.id_buku
            ORDER BY p.real_time DESC LIMIT 5";
$resRecent = $conn->query($qRecent);

// 6. Denda yang belum dibayar anggota
$dendaBelumBayar = (int)$conn->query("SELECT COALESCE(SUM(total_denda), 0) FROM denda WHERE status_pembayaran = 'belum_bayar'")->fetch_row()[0];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Perpus - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= htmlspecialchars(app_url('assets/style.css'), ENT_QUOTES, 'UTF-8'); ?>?v=20261218">
</head>
<body>

<?php $nav_aktif = 'dashboard'; include __DIR__ . '/partials/navbar.php'; ?>

<main class="py-4">
<div class="container">
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-1">Dashboard</h1>
        <p class="text-muted mb-0">Perpustakaan Ceria. Selamat datang kembali, <?= htmlspecialchars($_SESSION['user']); ?>.</p>
    </div>

    <?php if ($totalTerlambat > 0): ?>
        <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-2" role="status">
            <span><strong><?= $totalTerlambat; ?> peminjaman terlambat.</strong> Ingatkan anggota untuk mengembalikan bukunya.</span>
            <a href="peminjaman.php" class="btn btn-sm btn-warning fw-bold">Lihat peminjaman</a>
        </div>
    <?php endif; ?>
    <?php if ($dendaBelumBayar > 0): ?>
        <div class="alert alert-danger d-flex flex-wrap justify-content-between align-items-center gap-2" role="status">
            <span>Denda belum dibayar: <strong><?= rupiah($dendaBelumBayar); ?></strong></span>
            <a href="denda.php" class="btn btn-sm btn-danger fw-bold">Lihat denda</a>
        </div>
    <?php endif; ?>

    <div class="row g-3">
        <div class="col-6 col-lg-3">
            <a href="daftar_buku.php" class="stat stat-biru">
                <div class="stat-label">Total koleksi</div>
                <div class="stat-nilai"><?= number_format($totalJudul); ?></div>
                <div class="stat-info">judul, <?= number_format($totalBuku); ?> eksemplar tersedia</div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="peminjaman.php" class="stat stat-biru">
                <div class="stat-label">Sedang dipinjam</div>
                <div class="stat-nilai"><?= $pinjamAktif; ?></div>
                <div class="stat-info">peminjaman berjalan</div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="peminjaman.php" class="stat <?= $totalTerlambat > 0 ? 'stat-kuning' : 'stat-hijau'; ?>">
                <div class="stat-label">Terlambat</div>
                <div class="stat-nilai"><?= $totalTerlambat; ?></div>
                <div class="stat-info"><?= $totalTerlambat > 0 ? 'perlu ditindaklanjuti' : 'semua tepat waktu'; ?></div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="denda.php" class="stat stat-hijau">
                <div class="stat-label">Denda masuk</div>
                <div class="stat-nilai fs-4"><?= rupiah((int)$dendaMasuk); ?></div>
                <div class="stat-info">sudah dilunasi</div>
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm p-4 mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 fw-bold mb-0">Peminjaman terakhir</h2>
            <a href="peminjaman.php" class="small">Lihat semua</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Anggota</th>
                        <th scope="col">Buku</th>
                        <th scope="col" class="d-none d-md-table-cell">Tgl pinjam</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($resRecent && $resRecent->num_rows > 0): ?>
                    <?php while ($row = $resRecent->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($row['username']); ?></td>
                            <td><?= htmlspecialchars($row['judul']); ?></td>
                            <td class="d-none d-md-table-cell"><?= tgl_id($row['tanggal_pinjam']); ?></td>
                            <td>
                                <?php if ($row['status'] !== 'dipinjam'): ?>
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">Dikembalikan</span>
                                <?php elseif ($row['tanggal_jatuh_tempo'] < $tglSekarang): ?>
                                    <span class="badge text-bg-danger">Terlambat</span>
                                <?php else: ?>
                                    <span class="badge bg-success-subtle text-success-emphasis">Dipinjam</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada aktivitas peminjaman.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</main>

<footer class="py-4 bg-white border-top mt-5">
    <div class="container text-center">
        <span class="text-muted small">&copy; <?= date('Y'); ?> E-Perpus Digital - MVC Bootstrap Layout</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>