<?php
// Satu kartu buku di katalog. Butuh: $row (baris buku), $urlDetail (awal link, mis. 'detail_buku.php?id=')
?>
<a href="<?= $urlDetail . (int)$row['id_buku']; ?>" class="buku-card-link">
    <div class="card border-0 shadow-sm buku-card">
        <?= cover_buku($row); ?>
        <div class="card-body">
            <h2 class="judul"><?= htmlspecialchars($row['judul']); ?></h2>
            <p class="text-muted small mb-2 text-truncate"><?= htmlspecialchars($row['penulis']); ?></p>
            <?php if ($row['stok'] > 0): ?>
                <span class="badge bg-success-subtle text-success-emphasis">Tersedia: <?= (int)$row['stok']; ?></span>
            <?php else: ?>
                <span class="badge bg-secondary-subtle text-secondary-emphasis">Stok habis</span>
            <?php endif; ?>
        </div>
    </div>
</a>
