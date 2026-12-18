<?php
include_once __DIR__ . '/../controller/c_guard.php';
wajib_login('user');
include_once '../controller/c_pinjam_buku.php'; // proses jika ada submit "Pinjam" (harus sebelum output HTML)

$id = $_GET['id'] ?? ($_POST['id_buku'] ?? null);
$data = null;

if ($id) {
    $idEsc = mysqli_real_escape_string($conn, $id);
    $res = $conn->query("SELECT * FROM buku WHERE id_buku = '$idEsc'");
    $data = $res ? $res->fetch_assoc() : null;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Perpus - Detail Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= aset('style.css'); ?>">
</head>
<body>

<?php $nav_aktif = 'buku'; include __DIR__ . '/partials/navbar.php'; ?>

<main class="py-4">
<div class="container">

    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="daftar_buku_user.php">Katalog buku</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detail buku</li>
        </ol>
    </nav>

    <?php if (!$data): ?>
        <div class="alert alert-warning">Buku tidak ditemukan.</div>
        <a href="daftar_buku_user.php" class="btn btn-secondary">Kembali ke katalog</a>
    <?php else: ?>

        <?php if ($pesan_pinjam && $pesan_pinjam[0] === 'gagal'): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($pesan_pinjam[1]); ?></div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm">
            <div class="row g-0">
                <div class="col-md-4 p-4 pb-0 pb-md-4">
                    <?= cover_buku($data, 'cover-besar'); ?>
                </div>
                <div class="col-md-8">
                    <div class="card-body p-4">
                        <h1 class="h3 fw-bold mb-3"><?= htmlspecialchars($data['judul']); ?></h1>

                        <table class="table table-borderless mb-4" style="max-width: 480px;">
                            <tr>
                                <th class="text-muted" style="width:140px;">Penulis</th>
                                <td>: <?= htmlspecialchars($data['penulis']); ?></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Penerbit</th>
                                <td>: <?= htmlspecialchars($data['penerbit'] ?? '-'); ?></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Tahun terbit</th>
                                <td>: <?= htmlspecialchars($data['tahun_terbit'] ?? '-'); ?></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Nomor buku</th>
                                <td>: <?= htmlspecialchars($data['nomor_buku'] ?? '-'); ?></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Harga</th>
                                <td>: <?= rupiah((int)$data['harga']); ?> <small class="text-muted">(ganti rugi jika buku hilang)</small></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Stok</th>
                                <td>:
                                    <?php if ($data['stok'] > 0): ?>
                                        <span class="badge bg-success"><?= $data['stok']; ?> tersedia</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Stok habis</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </table>

                        <?php if (!empty($data['sinopsis'])): ?>
                            <h2 class="h6 fw-bold">Sinopsis</h2>
                            <p class="mb-4"><?= nl2br(htmlspecialchars($data['sinopsis'])); ?></p>
                        <?php endif; ?>

                        <div class="d-flex flex-wrap gap-2">
                            <?php if ($data['stok'] > 0): ?>
                                <form action="detail_buku_user.php?id=<?= $data['id_buku']; ?>" method="POST"
                                      onsubmit="return confirm('Pinjam buku \'<?= htmlspecialchars(addslashes($data['judul'])); ?>\'?');">
                                    <input type="hidden" name="id_buku" value="<?= $data['id_buku']; ?>">
                                    <button type="submit" name="pinjam_buku" class="btn btn-primary fw-bold px-4">Pinjam buku ini</button>
                                </form>
                            <?php else: ?>
                                <button type="button" class="btn btn-secondary fw-bold px-4" disabled>Stok habis</button>
                            <?php endif; ?>
                            <a href="daftar_buku_user.php" class="btn btn-outline-secondary">Kembali ke katalog</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php endif; ?>
</div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
