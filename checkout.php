<?php
// Menerima data dari form sebelumnya
$nama     = $_POST['nama'];
$email    = $_POST['email'];
$telepon  = $_POST['telepon'];
$jumlah   = $_POST['jumlah'];
$event_id = $_POST['event_id'];

// Contoh data event (nanti bisa ambil dari database)
$event_name  = "Music Fest 2025";
$event_date  = "12 Februari 2025";
$event_place = "Jakarta Convention Center";
$harga_tiket = 250000;

$total = $jumlah * $harga_tiket;
?>

<style>
    .checkout-container {
        background: #ffffff;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .summary-box {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 12px;
        border-left: 5px solid #0d6efd;
        margin-bottom: 20px;
    }

    .btn-pay {
        width: 100%;
        padding: 15px;
        font-size: 18px;
        font-weight: 600;
        border-radius: 12px;
    }
</style>

<div class="container mt-4">

    <h2 class="fw-bold mb-4">Checkout Pembelian Tiket</h2>

    <div class="checkout-container">

        <h4 class="fw-bold mb-3">Ringkasan Pembeli</h4>

        <div class="summary-box">
            <p><strong>Nama:</strong> <?= $nama ?></p>
            <p><strong>Email:</strong> <?= $email ?></p>
            <p><strong>Telepon:</strong> <?= $telepon ?></p>
        </div>

        <h4 class="fw-bold mb-3">Ringkasan Event</h4>

        <div class="summary-box">
            <p><strong>Event:</strong> <?= $event_name ?></p>
            <p><strong>Tanggal:</strong> <?= $event_date ?></p>
            <p><strong>Lokasi:</strong> <?= $event_place ?></p>
            <p><strong>Harga Tiket:</strong> <span class="text-primary fw-bold">Rp <?= number_format($harga_tiket) ?></span></p>
            <p><strong>Jumlah Tiket:</strong> <?= $jumlah ?></p>
            <hr>
            <h4><strong>Total Bayar:</strong> <span class="text-success">Rp <?= number_format($total) ?></span></h4>
        </div>

        <form action="index.php?page=bayar" method="POST">

            <input type="hidden" name="nama" value="<?= $nama ?>">
            <input type="hidden" name="email" value="<?= $email ?>">
            <input type="hidden" name="telepon" value="<?= $telepon ?>">
            <input type="hidden" name="jumlah" value="<?= $jumlah ?>">
            <input type="hidden" name="event_id" value="<?= $event_id ?>">

            <input type="hidden" name="total" value="<?= $total ?>">

            <button type="submit" class="btn btn-primary btn-pay">Lanjut ke Pembayaran</button>
        </form>

    </div>

</div>
