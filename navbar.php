<?php
$page = $_GET['page'] ?? 'home'; 

function isActive($currentPage, $targetPage) {
    if ($currentPage === $targetPage) {
        return 'active';
    }
    return '';
}

function isDropdownActive($currentPage) {
    $dropdownPages = ['kelola_event', 'kelola_tiket', 'data_pembelian']; 
    if (in_array($currentPage, $dropdownPages)) {
        return 'active'; 
    }
    return '';
}
?>

<style>
    :root {
        --eventku-primary: #1D1145; 
        --eventku-accent: #E66C8A; 
        --eventku-secondary: #0DB5BB; 
        --eventku-gradient: linear-gradient(to right, var(--eventku-secondary), var(--eventku-accent));
    }

    /* Navbar Background */
    .navbar-eventku {
        background-color: white !important; 
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        border-bottom: 3px solid var(--eventku-secondary);
        font-family: 'Poppins', sans-serif;
    }

    /* Navbar Brand */
    .navbar-eventku .navbar-brand {
        color: var(--eventku-primary) !important;
        font-size: 1.75rem;
    }
    .navbar-eventku .navbar-brand span.accent {
        color: var(--eventku-accent) !important;
    }

    /* Nav Links */
    .navbar-eventku .nav-link {
        color: #333 !important; 
        font-weight: 600;
        transition: all 0.2s ease;
        border-bottom: 2px solid transparent;
        padding-bottom: 8px; 
    }
    
    /* 🌟 PERUBAHAN 1: Active State Style */
    .navbar-eventku .nav-link.active,
    .navbar-eventku .nav-link:hover, 
    .navbar-eventku .nav-link:focus {
        color: var(--eventku-secondary) !important; 
        border-bottom-color: var(--eventku-secondary);
    }
    
    /* Tombol CTA (Logout) */
    .cta-gradient-btn {
        background: var(--eventku-gradient);
        border: none;
        padding: 8px 15px;
        border-radius: 5px;
        font-weight: 600;
        transition: opacity 0.3s;
    }
    .cta-gradient-btn:hover {
        opacity: 0.9;
        color: white !important;
    }
    
    /* Dropdown - Tambahkan padding agar tidak terlalu mepet */
    .navbar-eventku .dropdown-menu {
        background-color: white !important;
        border: 1px solid #ddd;
        border-radius: 8px;
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
        padding: 5px 0;
    }
    .navbar-eventku .dropdown-item {
        color: #333 !important;
        transition: background-color 0.2s;
    }
    .navbar-eventku .dropdown-item:hover,
    .navbar-eventku .dropdown-item.active {
        background-color: var(--eventku-secondary) !important;
        color: white !important;
    }
    
    /* Toggler Icon untuk tampilan Mobile */
    .navbar-toggler {
        border-color: var(--eventku-secondary);
    }
    .navbar-toggler-icon {
        background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='rgba%280, 0, 0, 0.7%29' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");  
    }
</style>

<nav class="navbar navbar-expand-lg navbar-eventku sticky-top">
    <div class="container-fluid px-5">

        <a class="navbar-brand fw-bold" href="index.php?page=home">
            <i class="bi bi-ticket-perforated-fill" style="color: var(--eventku-secondary);"></i> 
            Event<span class="accent">Ku</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarEvent" aria-controls="navbarEvent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarEvent">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <li class="nav-item">
                    <a class="nav-link <?= isActive($page, 'home') ?>" href="index.php?page=home">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= isActive($page, 'event_admin') ?>" href="index.php?page=event_admin">Event</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= isActive($page, 'tiket') ?>" href="index.php?page=tiket">Tiket</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= isActive($page, 'riwayat') ?>" href="index.php?page=riwayat">Riwayat</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= isDropdownActive($page) ?>" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Kelola
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item <?= isActive($page, 'kelola_event') ?>" href="index.php?page=kelola_event">Kelola Event</a></li>
                        <li><a class="dropdown-item <?= isActive($page, 'kelola_tiket') ?>" href="index.php?page=kelola_tiket">Kelola Tiket</a></li>
                        <li><a class="dropdown-item <?= isActive($page, 'data_pembelian') ?>" href="index.php?page=data_pembelian">Data Pembelian</a></li>
                    </ul>
                </li>

            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="btn btn-sm text-white cta-gradient-btn ms-lg-3" href="logout.php">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>
            </ul>

        </div>
    </div>
</nav>