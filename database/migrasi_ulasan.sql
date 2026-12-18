-- Jalankan di phpMyAdmin (database perpustakaan) sebelum memakai fitur rating.
-- Satu baris = satu rating+ulasan dari satu anggota untuk satu buku (kirim ulang = update, bukan dobel).

CREATE TABLE IF NOT EXISTS ulasan (
    id_ulasan    INT NOT NULL AUTO_INCREMENT,
    id_buku      INT NOT NULL,
    id_anggota   INT NOT NULL,
    rating       TINYINT UNSIGNED NOT NULL,
    komentar     TEXT NULL,
    dibuat_pada  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    diubah_pada  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_ulasan),
    UNIQUE KEY satu_ulasan_per_anggota (id_buku, id_anggota),
    KEY idx_ulasan_buku (id_buku),
    CONSTRAINT chk_rating_1_5 CHECK (rating BETWEEN 1 AND 5),
    CONSTRAINT fk_ulasan_buku FOREIGN KEY (id_buku) REFERENCES buku (id_buku) ON DELETE CASCADE,
    CONSTRAINT fk_ulasan_anggota FOREIGN KEY (id_anggota) REFERENCES anggota (id_anggota) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
