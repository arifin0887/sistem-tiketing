<?php
include "koneksi.php"; 
$conn = $pdo;

$events = [];
try {
    // Query untuk mengambil semua event, diurutkan berdasarkan tanggal terbaru
    $stmt = $conn->prepare("SELECT 
        e.id_event, 
        e.nama_event, 
        e.tanggal_event, 
        e.lokasi,
        e.status,
        e.harga
    FROM 
        events e
    LEFT JOIN 
        tiket t ON e.id_event = t.id_event
    GROUP BY
        e.id_event
    ORDER BY 
        e.tanggal_event DESC");
    
    $stmt->execute();
    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Handle error database
    echo "<div class='alert alert-danger'>Gagal mengambil data event: " . $e->getMessage() . "</div>";
}
?>

<div class="container py-4">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="bi bi-calendar-event-fill" style="color: var(--eventku-primary);"></i> Kelola Event
        </h1>
        <a href="index.php?page=tambah" class="btn text-white cta-gradient-btn shadow-sm">
            <i class="bi bi-plus-circle-fill me-1"></i> Tambah Event
        </a>
    </div>
    
    <hr class="mb-4">

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 fw-bold" style="color: var(--eventku-primary);">Daftar Event</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <!-- <th>ID</th> -->
                            <th>Nama Event</th>
                            <th>Tanggal</th>
                            <th>Lokasi</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($events) > 0): ?>
                            <?php $no = 1; ?>
                            <?php foreach ($events as $event): ?>
                                
                                <tr>
                                    <th scope="row"><?= $no++; ?></th>
                                    <!-- <td><?= htmlspecialchars($event['id_event']) ?></td> -->
                                    <td><?= htmlspecialchars($event['nama_event']) ?></td>
                                    <td><?= date('d M Y', strtotime($event['tanggal_event'])) ?></td>
                                    <td><?= htmlspecialchars($event['lokasi']) ?></td>
                                    <td>
                                        <span class="badge bg-secondary"><?= $event['harga'] ?></span>
                                    </td>
                                    <td>
                                        <?php 
                                            // Menentukan badge berdasarkan status_aktif (asumsi: 1=Aktif, 0=Nonaktif)
                                            $status_class = ($event['status'] == 1) ? 'bg-success' : 'bg-warning text-dark';
                                            $status_text = ($event['status'] == 1) ? 'Tersedia' : 'Habis';
                                        ?>
                                        <span class="badge <?= $status_class ?>"><?= $status_text ?></span>
                                    </td>
                                    <td>
                                        <a href="index.php?page=edit&id=<?= $event['id_event'] ?>" class="btn btn-sm btn-info text-white me-1" title="Edit Event">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="index.php?page=kelola_tiket&event_id=<?= $event['id_event'] ?>" class="btn btn-sm btn-secondary me-1" title="Kelola Jenis Tiket">
                                            <i class="bi bi-ticket-perforated-fill"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal<?= $event['id_event'] ?>" title="Hapus Event">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                        
                                        <div class="modal fade" id="confirmDeleteModal<?= $event['event_id'] ?>" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="confirmDeleteModalLabel">Konfirmasi Hapus</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        Apakah Anda yakin ingin menghapus event **<?= htmlspecialchars($event['nama_event']) ?>**? Semua tiket terkait juga akan terhapus.
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <a href="aksi_hapus_event.php?id=<?= $event['event_id'] ?>" class="btn btn-danger">Ya, Hapus!</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="bi bi-info-circle-fill me-2"></i> Belum ada data event yang ditambahkan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            </div>
    </div>

</div>