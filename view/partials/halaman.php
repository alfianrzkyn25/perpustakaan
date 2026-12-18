<?php
// Navigasi halaman katalog. Butuh: $cari (hasil cari_buku), $q. Kata kunci ikut terbawa ke tiap halaman.
$hal = $cari['halaman'];
$total = $cari['total_halaman'];
if ($total > 1):
    $url = function (int $h) use ($q) {
        $p = [];
        if ($q !== '') { $p['q'] = $q; }
        if ($h > 1)    { $p['hal'] = $h; }
        return '?' . http_build_query($p);
    };
    // Semua nomor jika sedikit; jika banyak, tampilkan sekitar halaman aktif
    $nomor = [];
    for ($i = 1; $i <= $total; $i++) {
        if ($total <= 7 || $i === 1 || $i === $total || abs($i - $hal) <= 1) { $nomor[] = $i; }
    }
?>
<nav aria-label="Halaman katalog" class="mt-4">
    <ul class="pagination justify-content-center flex-wrap mb-0">
        <li class="page-item<?= $hal <= 1 ? ' disabled' : ''; ?>">
            <a class="page-link" href="<?= $url($hal - 1); ?>"<?= $hal <= 1 ? ' tabindex="-1" aria-disabled="true"' : ''; ?>>Sebelumnya</a>
        </li>
        <?php $sebelum = 0; foreach ($nomor as $n): ?>
            <?php if ($n - $sebelum > 1): ?><li class="page-item disabled"><span class="page-link">&hellip;</span></li><?php endif; ?>
            <li class="page-item<?= $n === $hal ? ' active' : ''; ?>">
                <a class="page-link" href="<?= $url($n); ?>"<?= $n === $hal ? ' aria-current="page"' : ''; ?> aria-label="Halaman <?= $n; ?>"><?= $n; ?></a>
            </li>
        <?php $sebelum = $n; endforeach; ?>
        <li class="page-item<?= $hal >= $total ? ' disabled' : ''; ?>">
            <a class="page-link" href="<?= $url($hal + 1); ?>"<?= $hal >= $total ? ' tabindex="-1" aria-disabled="true"' : ''; ?>>Berikutnya</a>
        </li>
    </ul>
</nav>
<?php endif; ?>
