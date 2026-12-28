-- Jalankan file ini di phpMyAdmin (tab SQL) pada database `perpustakaan` yang sudah ada.
-- Aman dijalankan di atas data yang sudah ada: hanya menambah 2 tabel baru, tidak mengubah tabel lama.

CREATE TABLE `ulasan_suka` (
  `id_ulasan` int NOT NULL,
  `id_anggota` int NOT NULL,
  `dibuat_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `ulasan_suka`
  ADD PRIMARY KEY (`id_ulasan`,`id_anggota`),
  ADD KEY `id_anggota` (`id_anggota`);

ALTER TABLE `ulasan_suka`
  ADD CONSTRAINT `ulasan_suka_ibfk_1` FOREIGN KEY (`id_ulasan`) REFERENCES `ulasan` (`id_ulasan`) ON DELETE CASCADE,
  ADD CONSTRAINT `ulasan_suka_ibfk_2` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id_anggota`) ON DELETE CASCADE;

CREATE TABLE `ulasan_komentar` (
  `id_komentar` int NOT NULL,
  `id_ulasan` int NOT NULL,
  `id_anggota` int NOT NULL,
  `komentar` text COLLATE utf8mb4_general_ci NOT NULL,
  `dibuat_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `ulasan_komentar`
  ADD PRIMARY KEY (`id_komentar`),
  ADD KEY `id_ulasan` (`id_ulasan`),
  ADD KEY `id_anggota` (`id_anggota`);

ALTER TABLE `ulasan_komentar`
  MODIFY `id_komentar` int NOT NULL AUTO_INCREMENT;

ALTER TABLE `ulasan_komentar`
  ADD CONSTRAINT `ulasan_komentar_ibfk_1` FOREIGN KEY (`id_ulasan`) REFERENCES `ulasan` (`id_ulasan`) ON DELETE CASCADE,
  ADD CONSTRAINT `ulasan_komentar_ibfk_2` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id_anggota`) ON DELETE CASCADE;
