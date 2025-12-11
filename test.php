<?php
require_once __DIR__ . "/libs/phpqrcode/qrlib.php";

QRcode::png("Test QR", "test.png", QR_ECLEVEL_L, 10);

echo "QR berhasil dibuat";
