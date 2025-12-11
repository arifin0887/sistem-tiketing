<?php
// cek_tiket.php
include "koneksi.php";

// baca JSON body
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

header('Content-Type: application/json; charset=utf-8');

if (!$data || !isset($data['kode'])) {
    echo json_encode(['success' => false, 'message' => 'Kode tidak diterima']);
    exit;
}

$kode = trim($data['kode']);
$mark_used = isset($data['mark_used']) ? (int)$data['mark_used'] : 0;

try {
    $stmt = $conn->prepare("SELECT p.*, e.nama_event FROM pembelian p JOIN events e ON p.id_event = e.id_event WHERE p.kode_tiket = :kode LIMIT 1");
    $stmt->execute([':kode' => $kode]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        echo json_encode(['success' => false, 'message' => 'Tiket tidak ditemukan']);
        exit;
    }

    // jika sudah dipakai
    if ($row['status'] === 'used') {
        echo json_encode(['success' => false, 'message' => 'Tiket sudah dipakai (used).']);
        exit;
    }

    // jika diminta marking used, update status
    if ($mark_used === 1) {
        $u = $conn->prepare("UPDATE pembelian SET status = 'used' WHERE id_pembelian = :id");
        $u->execute([':id' => $row['id_pembelian']]);
    }

    // balikan info
    $message = "Event: " . $row['nama_event'] . "\nNama: " . $row['nama'] . "\nJumlah: " . $row['jumlah_tiket'] . "\nWaktu: " . $row['tgl_beli'];
    echo json_encode(['success' => true, 'message' => $message, 'data' => [
        'id_pembelian' => $row['id_pembelian'],
        'id_event' => $row['id_event'],
        'nama' => $row['nama'],
        'jumlah_tiket' => $row['jumlah_tiket']
    ]]);

} catch (Exception $e) {
    error_log("cek_tiket error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Server error']);
}
