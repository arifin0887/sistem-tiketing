<?php
include "koneksi.php";
$conn = $pdo;

// Ambil ID event dari URL
$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Query event berdasarkan id
$stmt = $conn->prepare("SELECT * FROM events WHERE id_event = :id LIMIT 1");
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$event = $stmt->fetch(PDO::FETCH_ASSOC);

// Jika event tidak ditemukan
if (!$event) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Event tidak ditemukan.</div></div>";
    exit;
}
?>

<style>
    .event-banner {
        height: 350px;
        width: 100%;
        object-fit: cover;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .info-box {
        background: #f8f9fa;
        padding: 15px 20px;
        border-radius: 12px;
        border-left: 5px solid #0d6efd;
        margin-bottom: 15px;
    }

    .ticket-box {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .ticket-btn {
        width: 100%;
        padding: 15px;
        border-radius: 12px;
        font-size: 18px;
        font-weight: 600;
    }
</style>

<div class="container mt-4">

    <!-- Banner Event -->
    <img src="assets/img/<?= htmlspecialchars($event['gambar']); ?>" class="event-banner mb-4" alt="Event">

    <div class="row">

        <!-- Detail Event -->
        <div class="col-md-8">
            <h2 class="fw-bold"><?= htmlspecialchars($event['nama_event']); ?></h2>

            <!-- Info Event -->
            <div class="info-box">
                <strong>Kategori:</strong> <?= htmlspecialchars($event['kategori']); ?>
            </div>
            <div class="info-box">
                <strong>Tanggal:</strong> <?= htmlspecialchars($event['tanggal_event']); ?>
            </div>
            <div class="info-box">
                <strong>Waktu:</strong> <?= htmlspecialchars($event['waktu_event']); ?>
            </div>
            <div class="info-box">
                <strong>Lokasi:</strong> <?= htmlspecialchars($event['lokasi']); ?>
            </div>
            <div class="info-box">
                <strong>Alamat:</strong> <?= htmlspecialchars($event['alamat']); ?>
            </div>
            <div class="info-box">
                <strong>Penyelenggara:</strong> <?= htmlspecialchars($event['penyelenggara']); ?>
            </div>

            <hr>

            <!-- Deskripsi -->
            <h4 class="fw-semibold mt-3">Deskripsi Event</h4>
            <p class="text-secondary fs-5">
                <?= nl2br(htmlspecialchars($event['deskripsi'])); ?>
            </p>

        </div>

        <!-- Box Pembelian Tiket -->
        <div class="col-md-4">
            <div class="ticket-box">
                <h4 class="fw-bold mb-3">Beli Tiket</h4>

                <p class="text-secondary mb-1">Harga Tiket:</p>
                <h3 class="fw-bold text-primary">Rp <?= number_format($event['harga'], 0, ',', '.'); ?></h3>

                <hr>

                <label class="mb-1 fw-semibold">Jumlah Tiket</label>
                <input type="number" min="1" value="1" class="form-control mb-3" id="qty">

                <a href="index.php?page=beli_tiket&id=<?= $event['id_event']; ?>" 
                   class="btn btn-primary ticket-btn">
                    Beli Tiket
                </a>
            </div>
        </div>

    </div>

</div>
