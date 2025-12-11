<?php
// proses_beli.php (Revisi dengan Transaksi PDO)
include "koneksi.php";
$conn = $pdo;

// ... (Bagian include QRcode dan sanitasi input tetap sama) ...
require_once __DIR__ . "/libs/phpqrcode/qrlib.php";

$id_event = isset($_POST['id_event']) ? (int) $_POST['id_event'] : 0;
// ... (Variabel $nama, $email, $telepon, $jumlah tetap sama) ...
$nama    = isset($_POST['nama']) ? trim($_POST['nama']) : '';
$email   = isset($_POST['email']) ? trim($_POST['email']) : '';
$telepon = isset($_POST['telepon']) ? trim($_POST['telepon']) : '';
$jumlah  = isset($_POST['jumlah']) ? (int) $_POST['jumlah'] : 1;

if ($id_event <= 0 || empty($nama) || empty($email) || empty($telepon) || $jumlah < 1) {
    echo "<script>alert('Data tidak valid!'); window.history.back();</script>";
    exit;
}

// ambil harga event
$stmt = $conn->prepare("SELECT harga FROM events WHERE id_event = :id LIMIT 1");
$stmt->execute([':id' => $id_event]);
$event = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$event) {
    echo "<script>alert('Event tidak ditemukan'); window.location='index.php?page=event';</script>";
    exit;
}

$harga = (int) $event['harga'];
$total = $harga * $jumlah;

// --- MEMULAI TRANSAKSI ---
$conn->beginTransaction();

try {
    // 1. INSERT pembelian
    $ins = $conn->prepare("
        INSERT INTO pembelian (id_event, nama, email, telepon, jumlah, total, tgl_beli, status)
        VALUES (:id_event, :nama, :email, :telepon, :jumlah, :total, NOW(), 'valid')
    ");
    $ins->execute([
        ':id_event' => $id_event,
        ':nama' => $nama,
        ':email' => $email,
        ':telepon' => $telepon,
        ':jumlah' => $jumlah,
        ':total' => $total
    ]);

    $id_pembelian = $conn->lastInsertId();

    // 2. GENERATE QR CODE dan Kode Unik
    $kode = 'TIKET-' . date('YmdHis') . '-' . strtoupper(substr(md5($id_pembelian . microtime()), 0, 8));
    $qrDir = __DIR__ . '/qrcode';
    
    if (!is_dir($qrDir)) {
        // PERIKSA DAN BUAT FOLDER
        if (!mkdir($qrDir, 0755, true)) {
            // Jika pembuatan folder gagal, lempar exception
            throw new Exception("Gagal membuat folder QR code.");
        }
    }

    $qrFile = $qrDir . '/tiket-' . $id_pembelian . '.png';
    $qrPathRelative = 'qrcode/tiket-' . $id_pembelian . '.png';

    // Pastikan QRcode library bisa menulis ke file
    if (!QRcode::png($kode, $qrFile, QR_ECLEVEL_L, 6, 2)) {
        throw new Exception("Gagal membuat file QR code.");
    }

    // 3. UPDATE kode_tiket & qr_image
    $up = $conn->prepare("UPDATE pembelian SET kode_tiket = :kode, qr_image = :qr WHERE id_pembelian = :id");
    $up->execute([
        ':kode' => $kode,
        ':qr' => $qrPathRelative,
        ':id' => $id_pembelian
    ]);

    // Jika semua langkah (INSERT, Generate QR, UPDATE) berhasil:
    $conn->commit();

    // redirect ke halaman tiket
    header("Location: index.php?page=tiket&id=" . $id_pembelian);
    exit;

} catch (Exception $e) {
    // Jika ada langkah yang gagal, batalkan semua perubahan database
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    
    error_log("Error proses_beli: " . $e->getMessage());
    echo "<script>alert('Terjadi kesalahan saat proses pembelian. Pembelian dibatalkan. Pesan: " . htmlspecialchars($e->getMessage()) . "'); window.history.back();</script>";
    exit;
}
?>