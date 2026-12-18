<?php
include_once __DIR__ . '/c_guard.php';
include_once __DIR__ . '/../models/m_koneksi.php';

// Pencarian katalog (dipakai katalog admin dan peminjam): judul, penulis, atau penerbit, per halaman.
const BUKU_PER_HALAMAN = 24;
function cari_buku(mysqli $conn, string $q, int $halaman = 1): array {
    $like  = '%' . addcslashes($q, '%_\\') . '%';
    $where = $q === '' ? '' : ' WHERE judul LIKE ? OR penulis LIKE ? OR penerbit LIKE ?';

    $st = $conn->prepare("SELECT COUNT(*) FROM buku" . $where);
    if ($q !== '') {
        $st->bind_param('sss', $like, $like, $like);
    }
    $st->execute();
    $total = (int)$st->get_result()->fetch_row()[0];

    $totalHalaman = max(1, (int)ceil($total / BUKU_PER_HALAMAN));
    $halaman = min(max(1, $halaman), $totalHalaman);
    $limit  = BUKU_PER_HALAMAN;
    $offset = ($halaman - 1) * $limit;

    $sqlRating = " LEFT JOIN (SELECT id_buku, AVG(rating) AS rating_rata, COUNT(*) AS rating_jumlah FROM ulasan GROUP BY id_buku) u ON u.id_buku = buku.id_buku";
    $st = $conn->prepare("SELECT buku.*, COALESCE(u.rating_rata, 0) AS rating_rata, COALESCE(u.rating_jumlah, 0) AS rating_jumlah FROM buku" . $sqlRating . $where . " ORDER BY judul ASC LIMIT ? OFFSET ?");
    if ($q !== '') {
        $st->bind_param('sssii', $like, $like, $like, $limit, $offset);
    } else {
        $st->bind_param('ii', $limit, $offset);
    }
    $st->execute();

    return [
        'hasil' => $st->get_result(), 'total' => $total,
        'halaman' => $halaman, 'total_halaman' => $totalHalaman,
        'dari' => $total ? $offset + 1 : 0, 'sampai' => min($offset + $limit, $total),
    ];
}

$folderUploadFoto = __DIR__ . '/../assets/uploads/buku/';

// --- FUNGSI SIMPAN (TAMBAH/EDIT) ---
if (isset($_POST['simpan'])) {
    wajib_login('admin');
    $id_buku      = $_POST['id_buku'];
    $judul        = mysqli_real_escape_string($conn, $_POST['judul']);
    $penulis      = mysqli_real_escape_string($conn, $_POST['penulis']);
    $penerbit     = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $tahun_terbit = mysqli_real_escape_string($conn, $_POST['tahun_terbit']);
    $stok         = mysqli_real_escape_string($conn, $_POST['stok']);
    $sinopsis     = mysqli_real_escape_string($conn, trim($_POST['sinopsis'] ?? ''));
    $harga        = max(0, (int)($_POST['harga'] ?? 0));

    // --- Proses upload foto (opsional, admin bisa ganti foto) ---
    $namaFotoBaru = null;
    $uploadError  = null;

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $ekstensiDiizinkan = ['jpg', 'jpeg', 'png', 'webp'];
            $ekstensi = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            $ukuranMaks = 2 * 1024 * 1024; // 2MB

            if (!in_array($ekstensi, $ekstensiDiizinkan)) {
                $uploadError = 'Format foto harus JPG, JPEG, PNG, atau WEBP.';
            } elseif ($_FILES['foto']['size'] > $ukuranMaks) {
                $uploadError = 'Ukuran foto maksimal 2MB.';
            } else {
                if (!is_dir($folderUploadFoto)) {
                    mkdir($folderUploadFoto, 0755, true);
                }
                $namaFotoBaru = 'buku_' . uniqid() . '.' . $ekstensi;
                if (!move_uploaded_file($_FILES['foto']['tmp_name'], $folderUploadFoto . $namaFotoBaru)) {
                    $uploadError = 'Gagal mengunggah foto. Coba lagi.';
                    $namaFotoBaru = null;
                }
            }
        } else {
            $uploadError = 'Terjadi kesalahan saat mengunggah foto.';
        }
    }

    if ($uploadError) {
        echo "<script>alert('" . addslashes($uploadError) . "'); window.history.back();</script>";
        exit();
    }

    if (!empty($id_buku)) {
        $idEsc = mysqli_real_escape_string($conn, $id_buku);

        if ($namaFotoBaru) {
            // Hapus foto lama (jika ada) sebelum menyimpan foto baru
            $resLama = $conn->query("SELECT foto FROM buku WHERE id_buku='$idEsc'");
            if ($rowLama = $resLama->fetch_assoc()) {
                if (!empty($rowLama['foto']) && file_exists($folderUploadFoto . $rowLama['foto'])) {
                    @unlink($folderUploadFoto . $rowLama['foto']);
                }
            }
            $sql = "UPDATE buku SET judul='$judul', penulis='$penulis', penerbit='$penerbit', 
                    tahun_terbit='$tahun_terbit', stok='$stok', sinopsis='$sinopsis', harga='$harga', foto='$namaFotoBaru' WHERE id_buku='$idEsc'";
        } else {
            // Tidak upload foto baru, foto lama tetap dipertahankan
            $sql = "UPDATE buku SET judul='$judul', penulis='$penulis', penerbit='$penerbit', 
                    tahun_terbit='$tahun_terbit', stok='$stok', sinopsis='$sinopsis', harga='$harga' WHERE id_buku='$idEsc'";
        }
    } else {
        if ($namaFotoBaru) {
            $sql = "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, stok, sinopsis, harga, foto) 
                    VALUES ('$judul', '$penulis', '$penerbit', '$tahun_terbit', '$stok', '$sinopsis', '$harga', '$namaFotoBaru')";
        } else {
            $sql = "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, stok, sinopsis, harga) 
                    VALUES ('$judul', '$penulis', '$penerbit', '$tahun_terbit', '$stok', '$sinopsis', '$harga')";
        }
    }

    if ($conn->query($sql)) {
        echo "<script>alert('Data berhasil disimpan!'); window.location.href='../view/daftar_buku.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data: " . addslashes($conn->error) . "');</script>";
    }
    exit();
}

// Logika Hapus: hanya POST (link GET bisa terpicu dari situs lain) dan hanya admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {
    wajib_login('admin');
    $id = (int)($_POST['id_buku'] ?? 0);

    // Hapus file foto fisik (jika ada) sebelum menghapus datanya
    $res = $conn->query("SELECT foto FROM buku WHERE id_buku = '$id'");
    if ($row = $res->fetch_assoc()) {
        if (!empty($row['foto']) && file_exists($folderUploadFoto . $row['foto'])) {
            @unlink($folderUploadFoto . $row['foto']);
        }
    }

    $sql = "DELETE FROM buku WHERE id_buku = '$id'";

    if ($conn->query($sql)) {
        echo "<script>alert('Buku berhasil dihapus'); window.location.href='../view/daftar_buku.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
    exit; // Berhenti di sini agar tidak menjalankan kode di bawahnya
}

?>
