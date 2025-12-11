<?php
// scan.php
include "koneksi.php";
?>
<div class="container mt-4">
    <h2>Scan Tiket (Petugas)</h2>

    <div id="reader" style="width:100%; max-width:600px;"></div>

    <div id="result" class="mt-3"></div>
</div>

<!-- html5-qrcode library -->
<script src="https://unpkg.com/html5-qrcode@2.3.7/minified/html5-qrcode.min.js"></script>

<script>
    const resultBox = document.getElementById('result');

    function onScanSuccess(decodedText, decodedResult) {
        // stop scanner to prevent double-scan
        html5QrcodeScanner.clear().then(_ => {
            resultBox.innerHTML = '<div class="alert alert-info">Memeriksa tiket...</div>';

            // kirim ke server untuk validasi
            fetch('cek_tiket.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({kode: decodedText, mark_used: 1})
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    resultBox.innerHTML = '<div class="alert alert-success"><strong>VALID</strong><br>' + data.message + '</div>';
                } else {
                    resultBox.innerHTML = '<div class="alert alert-danger"><strong>INVALID</strong><br>' + data.message + '</div>';
                }
            })
            .catch(err => {
                resultBox.innerHTML = '<div class="alert alert-danger">Terjadi kesalahan: ' + err + '</div>';
            });
        }).catch(err => {
            console.error('clear failed', err);
        });
    }

    function onScanFailure(error) {
        // optional: console.warn(`Scan failure: ${error}`);
    }

    const html5QrcodeScanner = new Html5Qrcode("reader");
    const config = { fps: 10, qrbox: { width: 300, height: 300 }};

    Html5Qrcode.getCameras().then(devices => {
        if (devices && devices.length) {
            // pilih camera belakang jika tersedia
            const cameraId = devices[0].id;
            html5QrcodeScanner.start(
                cameraId,
                config,
                onScanSuccess,
                onScanFailure
            ).catch(err => {
                document.getElementById('result').innerHTML = '<div class="alert alert-danger">Gagal mengakses kamera: ' + err + '</div>';
            });
        } else {
            document.getElementById('result').innerHTML = '<div class="alert alert-warning">Kamera tidak ditemukan.</div>';
        }
    }).catch(err => {
        document.getElementById('result').innerHTML = '<div class="alert alert-danger">Error mendapatkan kamera: ' + err + '</div>';
    });
</script>
