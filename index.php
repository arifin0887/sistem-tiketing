<?php
require_once 'koneksi.php';

if (!isset($_SESSION['user_id']) && 
    (!isset($_GET['page']) || ($_GET['page'] != 'home' && $_GET['page'] != 'event'))) {
    
    // Jika Anda ingin semua halaman diakses sebelum login, hapus blok if ini.
    // Namun, jika ini adalah dashboard / sistem pemesanan, login biasanya diperlukan.
    // Jika home dan event boleh diakses umum:
    // Tidak perlu redirect, biarkan kode berlanjut.
    // Jika ini adalah Dashboard Admin yang memerlukan login, gunakan ini:
    /*
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
    */
}

?>

<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        
        <title>EventKu | Sistem Pemesanan Tiket Event</title>
        <meta content="Sistem untuk memesan tiket berbagai event." name="description">
        <meta content="event, tiket, pemesanan, eventku" name="keywords">

        <link rel="icon" href="assets/img/smk.png">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

        <link href="https://fonts.gstatic.com" rel="preconnect">
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

        <style>
            .footer-eventku {
                background-color: #1D1145; 
                color: #f0f4f8; 
                padding: 30px 0;
                font-family: 'Poppins', sans-serif;
                border-top: 3px solid #0DB5BB; 
            }

            .footer-eventku .copyright span {
                font-weight: 700;
            }

            .footer-eventku .credits a {
                color: #E66C8A;
                text-decoration: none;
                font-weight: 600;
                transition: color 0.2s;
            }

            .footer-eventku .credits a:hover {
                color: #CF2E2E; 
            }

        </style>

        </head>

    <body>
        <?php
        
        include "navbar.php";
        ?>

        <main id="main" class="main">
            <?php
            $page = $_GET['page'] ?? 'home'; 

            switch ($page) {
                case 'home':
                    include "home.php";
                    break;

                case 'event':
                    include "event.php";
                    break;

                case 'tambah':
                    include "tambah_event.php";
                    break;

                case 'edit':
                    include "edit_event.php";
                    break;

                case 'event_admin':
                    include "kelola/event.php";
                    break;

                case 'tiket':
                    include "tiket.php";
                    break;

                case 'detail_event':
                    include "detail_event.php";
                    break;

                case 'beli_tiket':
                    include "beli_tiket.php";
                    break;
                
                default:
                    echo "<div class='container py-5 text-center'>";
                    echo "<h3><i class='bi bi-exclamation-triangle-fill text-danger'></i> Maaf. Halaman **`$page`** tidak ditemukan! (Error 404)</h3>";
                    echo "<p>Silakan kembali ke <a href='index.php?page=home' class='text-primary'>Halaman Utama</a>.</p>";
                    echo "</div>";
                    break;
            }
            ?>

        </main>

        <?php include "footer.php"; ?>

        <a href="#" class="back-to-top d-flex align-items-center justify-content-center" style="position: fixed; right: 15px; bottom: 15px; width: 40px; height: 40px; background: #E66C8A; color: white; border-radius: 50%; transition: all 0.4s;">
            <i class="bi bi-arrow-up-short"></i>
        </a>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6Z+E7F6sY1f4g1F4xXk4yG2E6xQ7Q12w5E2z5P7Fspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"></script>

        <script>
            // Skrip sederhana untuk menampilkan tombol 'Back to Top'
            const backtotop = document.querySelector('.back-to-top');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 100) {
                    backtotop.classList.add('active');
                } else {
                    backtotop.classList.remove('active');
                }
            });
        </script>
        
        </body>
</html>