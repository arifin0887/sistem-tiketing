<?php
// beli_tiket.php
// menampilkan form pembelian berdasarkan id_event
include "koneksi.php";
$conn = $pdo;

if (!isset($_GET['id'])) {
    echo "<script>alert('Event tidak ditemukan'); window.location='index.php?page=event';</script>";
    exit;
}

$id_event = (int) $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM events WHERE id_event = :id LIMIT 1");
$stmt->execute([':id' => $id_event]);
$event = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$event) {
    echo "<script>alert('Event tidak ditemukan'); window.location='index.php?page=event';</script>";
    exit;
}
?>
<div class="container mt-4 mb-5">
    <h2 class="fw-bold mb-4">Pembelian Tiket — <?= htmlspecialchars($event['nama_event']); ?></h2>

    <div class="row">
        <div class="col-md-8">
            <!-- Form Pembelian -->
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <form action="proses_beli.php" method="POST">
                        <input type="hidden" name="id_event" value="<?= $event['id_event']; ?>">

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required placeholder="Masukkan nama lengkap">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required placeholder="contoh@email.com">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="text" name="telepon" class="form-control" required placeholder="08xxxxxxxxxx">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jumlah Tiket</label>
                            <input type="number" name="jumlah" class="form-control" min="1" value="1" required>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg">
                            Beli Tiket — Rp <?= number_format($event['harga'], 0, ',', '.'); ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Ringkasan Event -->
            <div class="p-4 bg-light rounded shadow-sm">
                <h5 class="fw-bold mb-3">Detail Event</h5>
                <p><strong>Event:</strong> <?= htmlspecialchars($event['nama_event']); ?></p>
                <p><strong>Tanggal:</strong> <?= htmlspecialchars($event['tanggal_event']); ?></p>
                <p><strong>Waktu:</strong> <?= htmlspecialchars($event['waktu_event']); ?></p>
                <p><strong>Lokasi:</strong> <?= htmlspecialchars($event['lokasi']); ?></p>
                <p><strong>Harga/Tiket:</strong> <span class="text-primary fw-bold">Rp <?= number_format($event['harga'], 0, ',', '.'); ?></span></p>
            </div>
        </div>
    </div>
</div>
