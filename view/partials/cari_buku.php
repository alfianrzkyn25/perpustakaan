<?php
// Toolbar pencarian katalog. Butuh: $q (kata kunci), $cari (hasil cari_buku)
?>
<form method="get" role="search" class="d-flex flex-wrap gap-2 mb-2">
    <label for="q" class="visually-hidden">Cari buku</label>
    <input type="search" id="q" name="q" class="form-control" style="flex: 1 1 14rem; max-width: 32rem;" value="<?= htmlspecialchars($q); ?>"
           placeholder="Cari judul, penulis, atau penerbit" autocomplete="off">
    <button type="submit" class="btn btn-primary">Cari</button>
    <?php if ($q !== ''): ?><a href="?" class="btn btn-outline-secondary">Reset pencarian</a><?php endif; ?>
</form>
<p class="text-muted small mb-3" role="status">
    <?php if ($cari['total'] === 0): ?>
        0 buku<?= $q !== '' ? ' untuk &ldquo;' . htmlspecialchars($q) . '&rdquo;' : ''; ?>
    <?php else: ?>
        Menampilkan <?= $cari['dari']; ?>&ndash;<?= $cari['sampai']; ?> dari <?= $cari['total']; ?> buku<?= $q !== '' ? ' untuk &ldquo;' . htmlspecialchars($q) . '&rdquo;' : ', urut judul'; ?>
    <?php endif; ?>
</p>
