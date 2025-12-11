<?php
require_once 'koneksi.php';
$conn = $pdo;

$errors = [];

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    echo "<div class='container py-4'><div class='alert alert-danger'>ID event tidak valid.</div></div>";
    return;
}

// Ambil data event
try {
    $stmt = $conn->prepare('SELECT * FROM events WHERE id_event = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $event = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$event) {
        echo "<div class='container py-4'><div class='alert alert-warning'>Event tidak ditemukan.</div></div>";
        return;
    }
} catch (PDOException $e) {
    echo "<div class='container py-4'><div class='alert alert-danger'>Kesalahan DB: " . htmlspecialchars($e->getMessage()) . "</div></div>";
    return;
}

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

    // Handle image upload (optional replace)
    $gambarName = $event['gambar'];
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
                $newName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $orig);
                $destDir = __DIR__ . '/assets/img/';
                if (!is_dir($destDir)) mkdir($destDir, 0755, true);
                $dest = $destDir . $newName;
                if (move_uploaded_file($tmp, $dest)) {
                    // optionally delete old file if exists and different
                    if (!empty($event['gambar']) && file_exists($destDir . $event['gambar']) && $event['gambar'] !== $newName) {
                        @unlink($destDir . $event['gambar']);
                    }
                    $gambarName = $newName;
                } else {
                    $errors[] = 'Gagal menyimpan file gambar.';
                }
            }
        } else {
            $errors[] = 'Terjadi kesalahan saat upload gambar.';
        }
    }

    if (empty($errors)) {
        try {
            $u = $conn->prepare('
                UPDATE events 
                SET 
                    nama_event=:nama, 
                    kategori=:kategori, 
                    deskripsi=:deskripsi, 
                    gambar=:gambar, 
                    tanggal_event=:tanggal, 
                    waktu_event=:waktu, 
                    lokasi=:lokasi, 
                    alamat=:alamat, 
                    harga=:harga, 
                    status=:status, 
                    penyelenggara=:penyelenggara
                WHERE id_event=:id
            ');
            $u->execute([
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
                ':penyelenggara' => $penyelenggara,
                ':id' => $id   // jangan lupa ini
            ]);

            echo "<script>alert('Event berhasil diperbarui.'); window.location='index.php?page=event_admin';</script>";
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Gagal menyimpan perubahan: ' . $e->getMessage();
        }
    }
    // refresh $event with posted values for form display
    $event = array_merge($event, [
        'nama_event' => $_POST['nama_event'] ?? $event['nama_event'],
        'kategori' => $_POST['kategori'] ?? $event['kategori'],
        'deskripsi' => $_POST['deskripsi'] ?? $event['deskripsi'],
        'tanggal_event' => $_POST['tanggal_event'] ?? $event['tanggal_event'],
        'waktu_event' => $_POST['waktu_event'] ?? $event['waktu_event'],
        'lokasi' => $_POST['lokasi'] ?? $event['lokasi'],
        'alamat' => $_POST['alamat'] ?? $event['alamat'],
        'harga' => $_POST['harga'] ?? $event['harga'],
        'status' => $_POST['status'] ?? $event['status'],
        'penyelenggara' => $_POST['penyelenggara'] ?? $event['penyelenggara'],
        'gambar' => $gambarName,
    ]);
}

?>

<div class="container py-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="bi bi-pencil-square" style="color: var(--eventku-primary);"></i> Edit Event</h1>
        <a href="index.php?page=event_admin" class="btn text-white cta-gradient-btn shadow-sm">Kembali ke Daftar Event</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?></ul></div>
    <?php endif; ?>

    <div class="card shadow">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label class="form-label">Nama Event</label>
                            <input type="text" name="nama_event" class="form-control" value="<?= htmlspecialchars($event['nama_event'] ?? '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <input type="text" name="kategori" class="form-control" value="<?= htmlspecialchars($event['kategori'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="6"><?= htmlspecialchars($event['deskripsi'] ?? '') ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal</label>
                                <input type="date" name="tanggal_event" class="form-control" value="<?= htmlspecialchars($event['tanggal_event'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Waktu</label>
                                <input type="time" name="waktu_event" class="form-control" value="<?= htmlspecialchars($event['waktu_event'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Lokasi</label>
                            <input type="text" name="lokasi" class="form-control" value="<?= htmlspecialchars($event['lokasi'] ?? '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat (lengkap)</label>
                            <textarea name="alamat" class="form-control"><?= htmlspecialchars($event['alamat'] ?? '') ?></textarea>
                        </div>

                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Gambar Saat Ini</label>
                            <?php if (!empty($event['gambar']) && file_exists(__DIR__ . '/assets/img/' . $event['gambar'])): ?>
                                <div class="mb-2"><img src="assets/img/<?= htmlspecialchars($event['gambar']) ?>" alt="gambar" style="max-width:100%;height:auto;border-radius:6px;" /></div>
                            <?php else: ?>
                                <div class="mb-2 text-muted">Belum ada gambar.</div>
                            <?php endif; ?>
                            <label class="form-label">Ganti Gambar (opsional)</label>
                            <input type="file" name="gambar" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control" value="<?= htmlspecialchars($event['harga'] ?? 0) ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="tersedia" <?= (($event['status'] ?? '') === 'tersedia') ? 'selected' : '' ?>>Tersedia</option>
                                <option value="habis" <?= (($event['status'] ?? '') === 'habis') ? 'selected' : '' ?>>Habis</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Penyelenggara</label>
                            <input type="text" name="penyelenggara" class="form-control" value="<?= htmlspecialchars($event['penyelenggara'] ?? '') ?>">
                        </div>

                        <div class="d-grid">
                            <button class="btn btn-primary" type="submit">Update</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
