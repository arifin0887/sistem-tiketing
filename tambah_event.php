<?php
require_once 'koneksi.php';
$conn = $pdo;

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_event'] ?? '');
    $kategori = trim($_POST['kategori'] ?? 'Umum');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $tanggal = trim($_POST['tanggal_event'] ?? '');
    $waktu = trim($_POST['waktu_event'] ?? '');
    $lokasi = trim($_POST['lokasi'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $harga = (int)($_POST['harga'] ?? 0);
    $status = trim($_POST['status'] ?? 'tersedia');
    $penyelenggara = trim($_POST['penyelenggara'] ?? '');

    if ($nama === '') $errors[] = 'Nama event harus diisi.';
    if ($tanggal === '') $errors[] = 'Tanggal event harus diisi.';
    if ($lokasi === '') $errors[] = 'Lokasi event harus diisi.';

    // Handle image upload
    $gambarName = '';
    if (!empty($_FILES['gambar']['name'])) {
        $file = $_FILES['gambar'];
        if ($file['error'] === UPLOAD_ERR_OK) {
            $tmp = $file['tmp_name'];
            $orig = basename($file['name']);
            $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif','webp'];
            if (!in_array($ext, $allowed)) {
                $errors[] = 'Tipe file tidak didukung. Gunakan JPG, PNG, GIF atau WEBP.';
            } else {
                // create unique name
                $gambarName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $orig);
                $destDir = __DIR__ . '/assets/img/';
                if (!is_dir($destDir)) mkdir($destDir, 0755, true);
                $dest = $destDir . $gambarName;
                if (!move_uploaded_file($tmp, $dest)) {
                    $errors[] = 'Gagal menyimpan file gambar.';
                }
            }
        } else {
            $errors[] = 'Terjadi kesalahan saat upload gambar.';
        }
    }

    if (empty($errors)) {
        try {
            $stmt = $conn->prepare("INSERT INTO events (nama_event, kategori, deskripsi, gambar, tanggal_event, waktu_event, lokasi, alamat, harga, status, penyelenggara) VALUES (:nama, :kategori, :deskripsi, :gambar, :tanggal, :waktu, :lokasi, :alamat, :harga, :status, :penyelenggara)");
            $stmt->execute([
                ':nama' => $nama,
                ':kategori' => $kategori,
                ':deskripsi' => $deskripsi,
                ':gambar' => $gambarName,
                ':tanggal' => $tanggal,
                ':waktu' => $waktu,
                ':lokasi' => $lokasi,
                ':alamat' => $alamat,
                ':harga' => $harga,
                ':status' => $status,
                ':penyelenggara' => $penyelenggara
            ]);

            echo "<script>alert('Event berhasil ditambahkan.'); window.location='index.php?page=event_admin';</script>";
            exit;
            // Clear POST data  
            $_POST = [];

        } catch (PDOException $e) {
            $errors[] = 'Gagal menyimpan ke database: ' . $e->getMessage();
        }
    }
}

?>

<div class="container py-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="bi bi-plus-circle-fill" style="color: var(--eventku-primary);"></i> Tambah Event</h1>
        <a href="index.php?page=event_admin" class="btn text-white cta-gradient-btn shadow-sm">Kembali</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card shadow">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label class="form-label">Nama Event</label>
                            <input type="text" name="nama_event" class="form-control" value="<?= htmlspecialchars($_POST['nama_event'] ?? '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <input type="text" name="kategori" class="form-control" value="<?= htmlspecialchars($_POST['kategori'] ?? 'Umum') ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="6"><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal</label>
                                <input type="date" name="tanggal_event" class="form-control" value="<?= htmlspecialchars($_POST['tanggal_event'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Waktu</label>
                                <input type="time" name="waktu_event" class="form-control" value="<?= htmlspecialchars($_POST['waktu_event'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Lokasi</label>
                            <input type="text" name="lokasi" class="form-control" value="<?= htmlspecialchars($_POST['lokasi'] ?? '') ?>" required>
                        </div>

                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <input type="text" name="alamat" class="form-control" value="<?= htmlspecialchars($_POST['alamat'] ?? '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Gambar Event</label>
                            <input type="file" name="gambar" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control" value="<?= htmlspecialchars($_POST['harga'] ?? 0) ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="tersedia" <?= (($_POST['status'] ?? '') === 'tersedia') ? 'selected' : '' ?>>Tersedia</option>
                                <option value="habis" <?= (($_POST['status'] ?? '') === 'habis') ? 'selected' : '' ?>>Habis</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Penyelenggara</label>
                            <input type="text" name="penyelenggara" class="form-control" value="<?= htmlspecialchars($_POST['penyelenggara'] ?? '') ?>">
                        </div>

                        <div class="d-grid">
                            <button class="btn btn-primary" type="submit">Simpan Event</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
