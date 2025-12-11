<style>
    /* Konsistensi Font Poppins (Jika menggunakan Bootstrap dengan font kustom) */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap');
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f0f4f8; /* Background lembut, konsisten dengan landing page */
    }

    /* Hero Section / Dashboard Summary Baru */
    .dashboard-summary {
        /* Menggunakan warna utama brand: Ungu Tua */
        background-color: #1D1145; 
        border-radius: 15px; /* Sedikit lebih rounded */
        padding: 50px 40px;
        color: white;
        box-shadow: 0 8px 15px rgba(29, 17, 69, 0.4); /* Shadow yang lebih kuat */
    }

    .dashboard-summary h1 {
        font-weight: 800; /* Lebih tebal */
        letter-spacing: 0.5px;
    }
    
    /* Tombol CTA Gradien (Aksen Pink/Merah Muda) */
    .cta-gradient-btn {
        background-image: linear-gradient(to right, #E66C8A 0%, #CF2E2E 100%);
        color: white !important;
        border: none;
        transition: all 0.3s ease;
        padding: 10px 25px;
        font-weight: 700;
    }
    .cta-gradient-btn:hover {
        background-image: linear-gradient(to right, #CF2E2E 0%, #E66C8A 100%);
        box-shadow: 0 5px 10px rgba(230, 108, 138, 0.4);
        transform: translateY(-2px);
    }
    
    /* Event Card yang Diperbarui */
    .event-card-admin {
        border: 1px solid #e0e0e0; /* Border lebih jelas */
        border-radius: 12px;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .event-card-admin img {
        height: 200px;
        object-fit: cover;
    }

    .event-card-admin:hover {
        transform: translateY(-4px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    }

    /* Mengubah warna primer Bootstrap ke warna brand (jika diperlukan untuk badge dll) */
    .text-brand-primary {
        color: #1D1145 !important;
    }
    .text-brand-accent {
        color: #0DB5BB !important;
    }
    .btn-brand-primary {
        background-color: #1D1145 !important;
        border-color: #1D1145 !important;
        color: white !important;
    }
    .btn-brand-primary:hover {
        background-color: #0DB5BB !important;
        border-color: #0DB5BB !important;
    }
</style>

<div class="container mt-5">

    <div class="dashboard-summary mb-5">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="display-5">Dashboard Admin EventKu</h1>
                <p class="mt-2 fs-5 text-light">
                    Kelola semua event, transaksi, dan pengguna dengan mudah.
                </p>
            </div>
        </div>
    </div>
    
    <h3 class="mb-4 fw-bold text-brand-primary">Ringkasan Kinerja</h3>
    <div class="row mb-5">
        <div class="col-md-3">
            <div class="card p-3 shadow-sm border-start border-5 border-success">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-success fw-bold">Penjualan (Bulan Ini)</h6>
                    <h4 class="card-title fw-bolder">Rp 120.000.000</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 shadow-sm border-start border-5 border-[#E66C8A]">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 fw-bold" style="color:#E66C8A;">Total Tiket Terjual</h6>
                    <h4 class="card-title fw-bolder">15.450</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 shadow-sm border-start border-5 border-info">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-info fw-bold">Event Aktif</h6>
                    <h4 class="card-title fw-bolder">45</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 shadow-sm border-start border-5 border-warning">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-warning fw-bold">Pengguna Baru (Hari Ini)</h6>
                    <h4 class="card-title fw-bolder">120</h4>
                </div>
            </div>
        </div>
    </div>


    <h3 class="mb-4 fw-bold text-brand-primary">Kelola Event</h3>

    <div class="row">

        <div class="col-md-4 mb-4">
            <div class="card event-card-admin shadow-sm">
                <img src="assets/img/people-festival.jpg" class="card-img-top" alt="Event">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="card-title fw-bold text-brand-primary mb-0">Music Fest 2025</h5>
                        <span class="badge rounded-pill bg-success">PUBLISHED</span>
                    </div>
                    <p class="card-text text-secondary mb-3 small">
                        Festival musik terbesar tahun ini, jangan sampai ketinggalan!
                    </p>
                    <div class="d-flex justify-content-between">
                        <a href="#" class="btn btn-sm btn-brand-primary flex-grow-1 me-2">Edit</a>
                        <a href="#" class="btn btn-sm btn-outline-danger">Hapus</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card event-card-admin shadow-sm">
                <img src="assets/img/expo.jpg" class="card-img-top" alt="Event">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="card-title fw-bold text-brand-primary mb-0">Tech Conference</h5>
                        <span class="badge rounded-pill bg-warning text-dark">DRAFT</span>
                    </div>
                    <p class="card-text text-secondary mb-3 small">
                        Konferensi teknologi modern dengan pembicara internasional.
                    </p>
                    <div class="d-flex justify-content-between">
                        <a href="#" class="btn btn-sm btn-brand-primary flex-grow-1 me-2">Edit</a>
                        <a href="#" class="btn btn-sm btn-outline-danger">Hapus</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card event-card-admin shadow-sm">
                <img src="assets/img/event3.jpg" class="card-img-top" alt="Event">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="card-title fw-bold text-brand-primary mb-0">Stand Up Comedy</h5>
                        <span class="badge rounded-pill bg-success">PUBLISHED</span>
                    </div>
                    <p class="card-text text-secondary mb-3 small">
                        Tertawa bersama komika terbaik Indonesia!
                    </p>
                    <div class="d-flex justify-content-between">
                        <a href="#" class="btn btn-sm btn-brand-primary flex-grow-1 me-2">Edit</a>
                        <a href="#" class="btn btn-sm btn-outline-danger">Hapus</a>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>