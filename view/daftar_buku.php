<?php
include_once __DIR__ . '/../controller/c_guard.php';
wajib_login('admin');
include_once __DIR__ . '/../controller/c_buku.php';

$q = trim($_GET['q'] ?? '');
$cari = cari_buku($conn, $q, (int)($_GET['hal'] ?? 1));
$result = $cari['hasil'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Perpus - Katalog buku</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS dari folder assets -->
    <link rel="stylesheet" href="<?= htmlspecialchars(app_url('assets/style.css'), ENT_QUOTES, 'UTF-8'); ?>?v=20261218">
</head>
<body>

<?php $nav_aktif = 'buku'; include __DIR__ . '/partials/navbar.php'; ?>

<main class="py-4">
<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Koleksi buku</h1>
            <p class="text-muted mb-0">Klik buku untuk melihat detail, mengedit, atau menghapus.</p>
        </div>
        <a href="edit_buku.php" class="btn btn-primary">Tambah buku</a>
    </div>

    <?php include __DIR__ . '/partials/cari_buku.php'; ?>

    <?php if ($cari['total'] > 0): ?>
        <?php $urlDetail = 'detail_buku.php?id='; ?>
        <div class="row g-3 g-md-4">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <?php include __DIR__ . '/partials/kartu_buku.php'; ?>
                </div>
            <?php endwhile; ?>
        </div>
        <?php include __DIR__ . '/partials/halaman.php'; ?>
    <?php elseif ($q !== ''): ?>
        <div class="text-center py-5">
            <p class="mb-3">Tidak ada buku yang cocok dengan &ldquo;<?= htmlspecialchars($q); ?>&rdquo;. Periksa ejaan atau coba kata kunci lain.</p>
            <a href="?" class="btn btn-outline-secondary">Reset pencarian</a>
        </div>
    <?php else: ?>
        <p class="text-center text-muted py-5">Belum ada buku di katalog. <a href="edit_buku.php">Tambah buku pertama</a>.</p>
    <?php endif; ?>
</div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
