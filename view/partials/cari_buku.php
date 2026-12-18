<?php
// Toolbar pencarian katalog. Butuh: $q (kata kunci), $cari (hasil cari_buku)
?>
<form method="get" role="search" class="row g-2 mb-2">
    <div class="col-12 col-md-8 col-lg-6">
        <label for="q" class="visually-hidden">Cari buku</label>
        <input type="search" id="q" name="q" class="form-control" value="<?= htmlspecialchars($q); ?>"
               placeholder="Cari judul, penulis, atau penerbit" autocomplete="off">
    </div>
    <div class="col-auto"><button type="submit" class="btn btn-primary">Cari</button></div>
    <?php if ($q !== ''): ?>
        <div class="col-auto"><a href="?" class="btn btn-outline-secondary">Reset pencarian</a></div>
    <?php endif; ?>
</form>
<p class="text-muted small mb-3" role="status">
    <?php if ($cari['total'] === 0): ?>
        0 buku<?= $q !== '' ? ' untuk &ldquo;' . htmlspecialchars($q) . '&rdquo;' : ''; ?>
    <?php else: ?>
        Menampilkan <?= $cari['dari']; ?>&ndash;<?= $cari['sampai']; ?> dari <?= $cari['total']; ?> buku<?= $q !== '' ? ' untuk &ldquo;' . htmlspecialchars($q) . '&rdquo;' : ', urut judul'; ?>
    <?php endif; ?>
</p>
