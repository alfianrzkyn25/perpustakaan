<?php
// Jalankan: php tests/uji_denda.php  (tanpa database)
include __DIR__ . '/../controller/c_kembali.php';

function cek($nama, $aktual, $harap) {
    if ($aktual !== $harap) {
        fwrite(STDERR, "GAGAL $nama: dapat " . json_encode($aktual) . ", harusnya " . json_encode($harap) . "\n");
        exit(1);
    }
    echo "ok  $nama\n";
}

$d = hitung_denda('2026-04-28', '2026-04-28', 'baik');
cek('tepat waktu, baik', $d['total'], 0);

$d = hitung_denda('2026-04-28', '2026-04-27', 'baik');
cek('lebih awal tidak dihitung terlambat', [$d['hari'], $d['total']], [0, 0]);

$d = hitung_denda('2026-04-28', '2026-05-03', 'baik');
cek('terlambat 5 hari', [$d['hari'], $d['total']], [5, 10000]);

$d = hitung_denda('2026-04-28', '2026-04-28', 'rusak');
cek('rusak tepat waktu', $d['total'], 25000);

$d = hitung_denda('2026-04-28', '2026-04-28', 'hilang');
cek('hilang tepat waktu', $d['total'], 100000);

$d = hitung_denda('2026-04-28', '2026-05-01', 'rusak');
cek('terlambat 3 hari + rusak dijumlah', [$d['denda_telat'], $d['denda_kondisi'], $d['total']], [6000, 25000, 31000]);

$d = hitung_denda('2026-04-28', '2026-04-28', 'ngawur');
cek('kondisi tidak dikenal = tanpa denda kondisi', $d['denda_kondisi'], 0);

$d = hitung_denda('2026-04-28', '2026-04-28', 'hilang', 75000);
cek('hilang = harga buku', $d['total'], 75000);

$d = hitung_denda('2026-04-28', '2026-04-28', 'hilang', 0);
cek('hilang, harga belum diisi = denda standar', $d['total'], 100000);

$d = hitung_denda('2026-04-28', '2026-04-30', 'hilang', 75000);
cek('hilang + terlambat 2 hari', [$d['denda_kondisi'], $d['total']], [75000, 79000]);

$d = hitung_denda('2026-04-28', '2026-04-28', 'rusak', 75000);
cek('rusak tidak memakai harga buku', $d['total'], 25000);

$d = hitung_denda('2026-04-28', '2026-04-28', 'baik', 75000);
cek('baik tidak didenda walau ada harga', $d['total'], 0);

echo "semua lolos\n";
