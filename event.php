<?php
include 'koneksi.php';
$conn = $pdo;

$stmt = $conn->prepare("SELECT * FROM events WHERE status='tersedia' ORDER BY id_event DESC");
$stmt->execute();
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    .event-title {
        font-weight: 700;
        letter-spacing: .5px;
    }

    .event-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        transition: .25s ease;
    }

    .event-card img {
        height: 200px;
        object-fit: cover;
    }

    .event-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 6px 18px rgba(0,0,0,0.15);
    }

    .event-btn {
        width: 100%;
        border-radius: 10px;
        padding: 10px;
        font-weight: 600;
    }

    .badge-category {
        position: absolute;
        top: 12px;
        left: 12px;
        background: rgba(0,0,0,.6);
        padding: 6px 12px;
        border-radius: 8px;
        color: #fff;
        font-size: 12px;
        font-weight: 600;
    }
</style>

<div class="container mt-4">

    <h2 class="mb-4 event-title">Daftar Semua Event</h2>

    <div class="row g-4">

        <?php if (count($events) > 0): ?>
            <?php foreach ($events as $row): ?>

                <div class="col-md-4">
                    <div class="card event-card shadow-sm position-relative">

                        <!-- Kategori -->
                        <span class="badge-category"><?= htmlspecialchars($row['kategori']); ?></span>

                        <!-- Gambar -->
                        <img src="assets/img/<?= htmlspecialchars($row['gambar']); ?>" alt="Event">

                        <div class="card-body">

                            <h5 class="fw-bold"><?= htmlspecialchars($row['nama_event']); ?></h5>

                            <p class="text-secondary mb-2">
                                <?= substr(htmlspecialchars($row['deskripsi']), 0, 90); ?>...
                            </p>

                            <p class="small text-muted mb-3">
                                📅 <?= $row['tanggal_event']; ?>  
                                | ⏰ <?= $row['waktu_event']; ?><br>
                                📍 <?= htmlspecialchars($row['lokasi']); ?>
                            </p>

                            <a href="index.php?page=detail_event&id=<?= $row['id_event']; ?>" 
                               class="btn btn-primary event-btn">
                                Lihat Detail
                            </a>

                        </div>
                    </div>
                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="col-12">
                <div class="alert alert-warning text-center">
                    Belum ada event tersedia.
                </div>
            </div>

        <?php endif; ?>

    </div>

</div>
