<?php
include_once __DIR__ . '/../controller/c_guard.php';
wajib_login('user');
include_once __DIR__ . '/../controller/c_pinjam_buku.php'; // proses jika ada submit "Pinjam" (harus sebelum output HTML)
include_once __DIR__ . '/../controller/c_ulasan.php';       // proses jika ada submit "kirim_ulasan" (harus sebelum output HTML)

$id = $_GET['id'] ?? ($_POST['id_buku'] ?? null);
$data = null;
$rating = ['rata' => 0, 'jumlah' => 0];
$ulasanSaya = null;
$semuaUlasan = null;
$statPinjam = ['sedang' => 0, 'selesai' => 0];

if ($id) {
    $idEsc = mysqli_real_escape_string($conn, $id);
    $res = $conn->query("SELECT * FROM buku WHERE id_buku = '$idEsc'");
    $data = $res ? $res->fetch_assoc() : null;

    if ($data) {
        $rating = ringkasan_rating($conn, (int)$id);
        $semuaUlasan = daftar_ulasan($conn, (int)$id);
        $statPinjam = statistik_peminjaman_buku($conn, (int)$id);
        if (!empty($_SESSION['id_anggota'])) {
            $ulasanSaya = ulasan_milik_saya($conn, (int)$id, (int)$_SESSION['id_anggota']);
        }
    }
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
    <link rel="stylesheet" href="<?= htmlspecialchars(app_url('assets/style.css'), ENT_QUOTES, 'UTF-8'); ?>?v=20261221">
</head>
<body class="detail-gelap">

<?php $nav_aktif = 'buku'; include __DIR__ . '/partials/navbar.php'; ?>

<main class="py-4">
<div class="container">

    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="daftar_buku_user.php">Katalog buku</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detail buku</li>
        </ol>
    </nav>

    <?php tampil_flash(); ?>

    <?php if (!$data): ?>
        <div class="alert alert-warning">Buku tidak ditemukan.</div>
        <a href="daftar_buku_user.php" class="btn btn-secondary">Kembali ke katalog</a>
    <?php else: ?>

        <?php if ($pesan_pinjam && $pesan_pinjam[0] === 'gagal'): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($pesan_pinjam[1]); ?></div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm buku-hero">
            <div class="row g-0">
                <div class="col-md-4 p-4 pb-0 pb-md-4">
                    <?= cover_buku($data, 'cover-besar'); ?>
                </div>
                <div class="col-md-8">
                    <div class="card-body p-4">
                        <h1 class="judul-buku mb-1"><?= htmlspecialchars($data['judul']); ?></h1>
                        <p class="penulis-buku mb-3"><?= htmlspecialchars($data['penulis']); ?><?php if (!empty($data['tahun_terbit'])): ?> &middot; <?= htmlspecialchars($data['tahun_terbit']); ?><?php endif; ?></p>

                        <div class="d-flex align-items-center gap-2 mb-3">
                            <?= bintang_html($rating['rata'], $rating['jumlah'], 'bintang-besar'); ?>
                            <span class="rating-teks">
                                <?= $rating['jumlah'] > 0
                                    ? number_format($rating['rata'], 1, ',', '.') . ' &middot; ' . $rating['jumlah'] . ' ulasan'
                                    : 'Belum ada ulasan'; ?>
                            </span>
                        </div>

                        <div class="d-flex flex-wrap gap-4 mb-4 text-muted small">
                            <span><strong class="text-body"><?= $statPinjam['sedang']; ?></strong> sedang dipinjam</span>
                            <span><strong class="text-body"><?= $statPinjam['selesai']; ?></strong> selesai dipinjam</span>
                        </div>

                        <table class="table table-borderless mb-4" style="max-width: 480px;">
                            <tr>
                                <th class="text-muted" style="width:140px;">Penerbit</th>
                                <td>: <?= htmlspecialchars($data['penerbit'] ?? '-'); ?></td>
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

        <section class="mt-4" aria-labelledby="judul-ulasan">
            <h2 id="judul-ulasan" class="h5 fw-bold mb-3">Ulasan pembaca</h2>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-4">
                    <?php if ($pesan_ulasan && $pesan_ulasan[0] === 'gagal'): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($pesan_ulasan[1]); ?></div>
                    <?php endif; ?>
                    <h3 class="h6 fw-bold mb-3"><?= $ulasanSaya ? 'Ubah rating Anda' : 'Beri rating buku ini'; ?></h3>
                    <form action="detail_buku_user.php?id=<?= (int)$data['id_buku']; ?>" method="POST">
                        <input type="hidden" name="id_buku" value="<?= (int)$data['id_buku']; ?>">
                        <fieldset class="bintang-pilih mb-3">
                            <legend class="visually-hidden">Pilih rating 1 sampai 5 bintang</legend>
                            <?php for ($b = 5; $b >= 1; $b--): ?>
                                <input type="radio" id="bintang<?= $b; ?>" name="rating" value="<?= $b; ?>"
                                    <?= ($ulasanSaya['rating'] ?? 0) == $b ? 'checked' : ''; ?> required>
                                <label for="bintang<?= $b; ?>" title="<?= $b; ?> bintang">&#9733;</label>
                            <?php endfor; ?>
                        </fieldset>
                        <div class="mb-3">
                            <label for="komentar" class="form-label text-muted small">Ulasan (opsional)</label>
                            <textarea class="form-control" id="komentar" name="komentar" rows="2" maxlength="1000"
                                placeholder="Bagaimana menurut Anda buku ini?"><?= htmlspecialchars($ulasanSaya['komentar'] ?? ''); ?></textarea>
                        </div>
                        <button type="submit" name="kirim_ulasan" class="btn btn-primary fw-bold px-4">Kirim rating</button>
                    </form>
                </div>
            </div>

            <?php if ($semuaUlasan && $semuaUlasan->num_rows > 0): ?>
                <div class="list-group">
                    <?php while ($u = $semuaUlasan->fetch_assoc()):
                        $idUlasan = (int)$u['id_ulasan'];
                        $sukaCount = jumlah_suka($conn, $idUlasan);
                        $akuSuka = !empty($_SESSION['id_anggota']) && sudah_suka($conn, $idUlasan, (int)$_SESSION['id_anggota']);
                        $komentarUlasan = daftar_komentar_ulasan($conn, $idUlasan);
                    ?>
                        <div class="list-group-item ulasan-item border-0 shadow-sm mb-2 rounded-3" id="ulasan-<?= $idUlasan; ?>">
                            <div class="d-flex gap-3">
                                <div class="avatar-bulat" aria-hidden="true"><?= strtoupper(substr($u['username'], 0, 1)); ?></div>
                                <div class="flex-grow-1">
                                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                                        <div>
                                            <div class="fw-semibold"><?= htmlspecialchars($u['username']); ?></div>
                                            <div class="text-muted small"><?= tgl_id($u['dibuat_pada']); ?></div>
                                        </div>
                                        <?= bintang_html((float)$u['rating'], 1, '', 'Rating ' . (int)$u['rating'] . ' dari 5'); ?>
                                    </div>
                                    <?php if (!empty($u['komentar'])): ?>
                                        <p class="mb-0 mt-2"><?= nl2br(htmlspecialchars($u['komentar'])); ?></p>
                                    <?php endif; ?>

                                    <div class="d-flex align-items-center gap-3 mt-2">
                                        <form action="detail_buku_user.php?id=<?= (int)$data['id_buku']; ?>#ulasan-<?= $idUlasan; ?>" method="POST" class="d-inline m-0">
                                            <input type="hidden" name="id_ulasan" value="<?= $idUlasan; ?>">
                                            <input type="hidden" name="id_buku" value="<?= (int)$data['id_buku']; ?>">
                                            <button type="submit" name="toggle_suka" class="btn btn-sm <?= $akuSuka ? 'btn-primary' : 'btn-outline-secondary'; ?>">
                                                <?= $akuSuka ? 'Disukai' : 'Suka'; ?><?= $sukaCount > 0 ? ' &middot; ' . $sukaCount : ''; ?>
                                            </button>
                                        </form>
                                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#komentar-<?= $idUlasan; ?>">
                                            Komentar<?= $komentarUlasan->num_rows > 0 ? ' &middot; ' . $komentarUlasan->num_rows : ''; ?>
                                        </button>
                                    </div>

                                    <div class="collapse mt-2" id="komentar-<?= $idUlasan; ?>">
                                        <?php if ($komentarUlasan->num_rows > 0): ?>
                                            <?php while ($k = $komentarUlasan->fetch_assoc()): ?>
                                                <div class="small border-top pt-2 mt-2">
                                                    <span class="fw-semibold"><?= htmlspecialchars($k['username']); ?></span>
                                                    <span class="text-muted"> &middot; <?= tgl_id($k['dibuat_pada']); ?></span>
                                                    <p class="mb-0"><?= nl2br(htmlspecialchars($k['komentar'])); ?></p>
                                                </div>
                                            <?php endwhile; ?>
                                        <?php endif; ?>
                                        <form action="detail_buku_user.php?id=<?= (int)$data['id_buku']; ?>#ulasan-<?= $idUlasan; ?>" method="POST" class="d-flex gap-2 mt-2">
                                            <input type="hidden" name="id_ulasan" value="<?= $idUlasan; ?>">
                                            <input type="hidden" name="id_buku" value="<?= (int)$data['id_buku']; ?>">
                                            <input type="text" name="komentar_ulasan" class="form-control form-control-sm" maxlength="500" placeholder="Tulis komentar&hellip;" required>
                                            <button type="submit" name="kirim_komentar_ulasan" class="btn btn-sm btn-primary">Kirim</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p class="text-muted">Belum ada ulasan. Jadilah yang pertama memberi rating.</p>
            <?php endif; ?>
        </section>

    <?php endif; ?>
</div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
