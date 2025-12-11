<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventKu – Platform Tiket Event Profesional</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom Font Poppins untuk kesan modern dan tebal */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f4f8; /* Background lebih lembut */
        }
        /* Custom Class untuk Gradien pada Button/Elemen Kunci */
        .cta-gradient {
            background-image: linear-gradient(to right, #E66C8A 0%, #CF2E2E 100%);
            transition: all 0.3s ease;
        }
        .cta-gradient:hover {
            background-image: linear-gradient(to right, #CF2E2E 0%, #E66C8A 100%);
            box-shadow: 0 10px 15px -3px rgba(230, 108, 138, 0.5), 0 4px 6px -2px rgba(230, 108, 138, 0.2);
        }
        /* Gradien untuk Judul Teks */
        .text-gradient {
            background-image: linear-gradient(to right, #1D1145, #0DB5BB);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="text-gray-800">

    <header class="bg-white/95 backdrop-blur-sm shadow-xl fixed w-full z-30">
        <div class="container mx-auto px-6 lg:px-16 py-4 flex justify-between items-center">
            <a href="/" class="text-3xl font-extrabold text-[#1D1145] tracking-tight">
                Event<span class="text-[#E66C8A]">Ku</span>
            </a>
            
            <nav class="hidden md:flex space-x-10 text-base font-semibold">
                <a href="#events" class="text-gray-700 hover:text-[#0DB5BB] transition duration-200 border-b-2 border-transparent hover:border-[#0DB5BB] pb-1">Event</a>
                <a href="#how-it-works" class="text-gray-700 hover:text-[#0DB5BB] transition duration-200 border-b-2 border-transparent hover:border-[#0DB5BB] pb-1">Panduan</a>
            </nav>

            <div class="space-x-3">
                <a href="login.php" class="text-gray-800 font-semibold hover:text-[#E66C8A] hidden sm:inline transition">Masuk</a>
                <a href="regis.php" class="cta-gradient text-white px-6 py-2.5 rounded-full font-bold shadow-lg transform hover:scale-105 transition duration-300">
                    Daftar
                </a>
            </div>
        </div>
    </header>

    <main>
        <section class="bg-cover bg-center pt-40 pb-32 min-h-[600px] flex items-center" 
                 style="background-image: url('https://tiketevent.id/wp-content/uploads/2025/05/BANNER2025FL.webp'); 
                        background-color: rgba(29, 17, 69, 0.85); 
                        background-blend-mode: multiply;">
            <div class="container mx-auto px-6 lg:px-16 text-center">
                <h1 class="text-6xl md:text-7xl font-extrabold text-white mb-6 leading-snug tracking-tight">
                    Tiket Event Resmi. <br class="hidden sm:inline"/> Tanpa Drama, <span class="text-[#F1A49E]">Tanpa Penipuan.</span>
                </h1>
                <p class="text-xl md:text-2xl text-gray-300 mb-12 max-w-4xl mx-auto font-light">
                    Platform tepercaya untuk konser, konferensi, dan festival favorit Anda.
                </p>
                
                <div class="bg-white p-2 rounded-xl shadow-2xl max-w-5xl mx-auto transform -translate-y-4 border-b-4 border-[#0DB5BB]">
                    <form id="search-form" class="flex items-center"> 
                        <svg class="w-6 h-6 ml-5 text-[#0DB5BB]" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        <input type="text" id="search-input" placeholder="Cari Event, Tanggal, atau Lokasi..." class="flex-grow p-4 text-lg border-none focus:ring-0 focus:outline-none placeholder-gray-500 bg-transparent">
                        
                        <button type="submit" class="cta-gradient text-white px-8 py-3 rounded-lg font-bold text-lg shadow-md hover:shadow-xl transition duration-300">
                            Cari Tiket
                        </button>
                    </form>
                </div>
            </div>
        </section>

        <section id="events" class="py-20 md:py-28 container mx-auto px-6 lg:px-16">
            <h2 class="text-4xl md:text-5xl font-extrabold text-center mb-16 text-[#1D1145]">
                Event Pilihan <span class="text-gradient">Minggu Ini</span>
            </h2>

            <div id="event-list-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden group hover:shadow-2xl transition duration-300 transform hover:scale-[1.02] border border-gray-100">
                    <div class="relative">
                        <img src="https://via.placeholder.com/600x400/1D1145/FFFFFF?text=Konser+Musik" alt="Konser Musik" class="w-full h-52 object-cover transition duration-300 group-hover:opacity-90">
                        <span class="absolute top-3 left-3 bg-[#E66C8A] text-white text-xs font-bold px-3 py-1 rounded-full shadow-md">POPULER</span>
                    </div>
                    <div class="p-6">
                        <p class="text-base font-bold text-[#0DB5BB] mb-2 uppercase">10 DES | 19:00 WIB</p>
                        <h3 class="text-2xl font-extrabold text-gray-900 mb-3 leading-snug">Festival Musik Jakarta</h3>
                        <div class="flex items-center text-sm text-gray-500 mb-4">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fillRule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clipRule="evenodd"></path></svg>
                            <span>Istora Senayan, Jakarta</span>
                        </div>
                        <div class="flex justify-between items-end border-t border-gray-100 pt-4 mt-2">
                            <p class="text-xl font-black text-[#1D1145]">
                                Rp 350.000<span class="text-sm font-normal text-gray-500">/tiket</span>
                            </p>
                            <a href="/event/1" class="text-[#E66C8A] font-semibold hover:text-[#CF2E2E] transition duration-200 flex items-center">
                                Beli Sekarang 
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-xl overflow-hidden group hover:shadow-2xl transition duration-300 transform hover:scale-[1.02] border border-gray-100">
                    <div class="relative">
                        <img src="https://via.placeholder.com/600x400/0DB5BB/FFFFFF?text=Seminar+Webinar" alt="Seminar Web" class="w-full h-52 object-cover transition duration-300 group-hover:opacity-90">
                        <span class="absolute top-3 left-3 bg-[#1D1145] text-white text-xs font-bold px-3 py-1 rounded-full shadow-md">VIRTUAL</span>
                    </div>
                    <div class="p-6">
                        <p class="text-base font-bold text-[#0DB5BB] mb-2 uppercase">20 DES | 10:00 WIB</p>
                        <h3 class="text-2xl font-extrabold text-gray-900 mb-3 leading-snug">Digital Marketing Summit</h3>
                        <div class="flex items-center text-sm text-gray-500 mb-4">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fillRule="evenodd" d="M4 4a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2H4zm10 2a2 2 0 11-4 0 2 2 0 014 0z" clipRule="evenodd"></path></svg>
                            <span>Online (Zoom Meeting)</span>
                        </div>
                        <div class="flex justify-between items-end border-t border-gray-100 pt-4 mt-2">
                            <p class="text-xl font-black text-[#1D1145]">
                                Rp 50.000<span class="text-sm font-normal text-gray-500">/akses</span>
                            </p>
                            <a href="/event/2" class="text-[#E66C8A] font-semibold hover:text-[#CF2E2E] transition duration-200 flex items-center">
                                Beli Sekarang 
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden group hover:shadow-2xl transition duration-300 transform hover:scale-[1.02] border border-gray-100">
                    <div class="relative">
                        <img src="https://via.placeholder.com/600x400/CF2E2E/FFFFFF?text=Festival+Seni" alt="Festival Seni" class="w-full h-52 object-cover transition duration-300 group-hover:opacity-90">
                        <span class="absolute top-3 left-3 bg-[#0DB5BB] text-white text-xs font-bold px-3 py-1 rounded-full shadow-md">BARU</span>
                    </div>
                    <div class="p-6">
                        <p class="text-base font-bold text-[#0DB5BB] mb-2 uppercase">01 JAN | 15:00 WIB</p>
                        <h3 class="text-2xl font-extrabold text-gray-900 mb-3 leading-snug">Pameran Seni Kontemporer</h3>
                        <div class="flex items-center text-sm text-gray-500 mb-4">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fillRule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clipRule="evenodd"></path></svg>
                            <span>Museum Nasional, Bandung</span>
                        </div>
                        <div class="flex justify-between items-end border-t border-gray-100 pt-4 mt-2">
                            <p class="text-xl font-black text-[#1D1145]">
                                Rp 100.000<span class="text-sm font-normal text-gray-500">/tiket</span>
                            </p>
                            <a href="/event/3" class="text-[#E66C8A] font-semibold hover:text-[#CF2E2E] transition duration-200 flex items-center">
                                Beli Sekarang 
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden group hover:shadow-2xl transition duration-300 transform hover:scale-[1.02] border border-gray-100">
                    <div class="relative">
                        <img src="https://via.placeholder.com/600x400/0DB5BB/1D1145?text=Lomba+Lari" alt="Lomba Lari" class="w-full h-52 object-cover transition duration-300 group-hover:opacity-90">
                        <span class="absolute top-3 left-3 bg-[#F1A49E] text-white text-xs font-bold px-3 py-1 rounded-full shadow-md">OUTDOOR</span>
                    </div>
                    <div class="p-6">
                        <p class="text-base font-bold text-[#0DB5BB] mb-2 uppercase">15 JAN | 05:00 WIB</p>
                        <h3 class="text-2xl font-extrabold text-gray-900 mb-3 leading-snug">Jakarta Marathon 10K</h3>
                        <div class="flex items-center text-sm text-gray-500 mb-4">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fillRule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clipRule="evenodd"></path></svg>
                            <span>Monumen Nasional, Jakarta</span>
                        </div>
                        <div class="flex justify-between items-end border-t border-gray-100 pt-4 mt-2">
                            <p class="text-xl font-black text-[#1D1145]">
                                Rp 250.000<span class="text-sm font-normal text-gray-500">/slot</span>
                            </p>
                            <a href="/event/4" class="text-[#E66C8A] font-semibold hover:text-[#CF2E2E] transition duration-200 flex items-center">
                                Daftar Sekarang 
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-16">
                <a href="/events" class="bg-[#1D1145] text-white px-8 py-3.5 rounded-full font-bold text-lg hover:bg-[#0DB5BB] transition duration-300 shadow-lg hover:shadow-xl">
                    Jelajahi Semua Event (200+) &rarr;
                </a>
            </div>
        </section>
        
        <section id="how-it-works" class="bg-white py-20 md:py-32">
            <div class="container mx-auto px-6 lg:px-16">
                <h2 class="text-4xl md:text-5xl font-extrabold text-center mb-16 text-[#1D1145]">
                    Langkah Mudah Dapatkan Tiket <span class="text-gradient">Resmi</span>
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-center">
                    
                    <div class="p-8 border-t-4 border-[#0DB5BB] rounded-xl bg-gray-50 hover:shadow-xl transition duration-300">
                        <span class="text-6xl font-black text-[#0DB5BB] block mb-4">1</span>
                        <h3 class="text-2xl font-bold mb-3 text-gray-900">Pilih Event</h3>
                        <p class="text-gray-600">Jelajahi kategori kami atau gunakan fitur pencarian untuk menemukan acara impian Anda.</p>
                    </div>

                    <div class="p-8 border-t-4 border-[#E66C8A] rounded-xl bg-gray-50 hover:shadow-xl transition duration-300">
                        <span class="text-6xl font-black text-[#E66C8A] block mb-4">2</span>
                        <h3 class="text-2xl font-bold mb-3 text-gray-900">Bayar Aman</h3>
                        <p class="text-gray-600">Selesaikan transaksi Anda melalui berbagai metode pembayaran yang terintegrasi (bank, e-wallet).</p>
                    </div>

                    <div class="p-8 border-t-4 border-[#1D1145] rounded-xl bg-gray-50 hover:shadow-xl transition duration-300">
                        <span class="text-6xl font-black text-[#1D1145] block mb-4">3</span>
                        <h3 class="text-2xl font-bold mb-3 text-gray-900">Dapatkan Tiket Digital</h3>
                        <p class="text-gray-600">Tiket unik ber-QR Code dikirimkan instan ke email dan siap divalidasi di lokasi.</p>
                    </div>

                </div>
            </div>
        </section>

    </main>

    <footer class="bg-[#1D1145] text-white py-12 md:py-16">
        <div class="container mx-auto px-6 lg:px-16 grid grid-cols-2 md:grid-cols-5 gap-8">
            
            <div class="col-span-2 md:col-span-2">
                <a href="/" class="text-3xl font-extrabold text-white tracking-tight">
                    Event<span class="text-[#E66C8A]">Ku</span>
                </a>
                <p class="text-sm text-gray-400 mt-3 max-w-xs">Tiket resmi, pengalaman tanpa batas. Partner event tepercaya Anda.</p>
            </div>

            <div>
                <h4 class="text-xl font-bold mb-4 text-[#0DB5BB]">Jelajahi</h4>
                <ul class="space-y-2 text-sm text-gray-300">
                    <li><a href="#events" class="hover:text-[#E66C8A] transition">Semua Event</a></li>
                    <li><a href="#" class="hover:text-[#E66C8A] transition">Kategori</a></li>
                    <li><a href="#" class="hover:text-[#E66C8A] transition">Event Virtual</a></li>
                    <li><a href="#" class="hover:text-[#E66C8A] transition">Jadi Penyelenggara</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-xl font-bold mb-4">Dukungan</h4>
                <ul class="space-y-2 text-sm text-gray-300">
                    <li><a href="#how-it-works" class="hover:text-[#E66C8A] transition">Panduan Pembelian</a></li>
                    <li><a href="#" class="hover:text-[#E66C8A] transition">FAQ</a></li>
                    <li><a href="/kebijakan" class="hover:text-[#E66C8A] transition">Kebijakan Privasi</a></li>
                    <li><a href="#" class="hover:text-[#E66C8A] transition">Syarat & Ketentuan</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-xl font-bold mb-4">Hubungi Kami</h4>
                <p class="text-sm text-gray-300">Email: support@eventku.id</p>
                <p class="text-sm text-gray-300 mt-1">Telp: +62 812-3456-7890</p>
                <div class="flex space-x-4 mt-4">
                    <a href="#" class="text-gray-400 hover:text-[#0DB5BB] transition text-2xl">I</a>
                    <a href="#" class="text-gray-400 hover:text-[#0DB5BB] transition text-2xl">F</a>
                    <a href="#" class="text-gray-400 hover:text-[#0DB5BB] transition text-2xl">T</a>
                </div>
            </div>
        </div>

        <div class="text-center border-t border-gray-700 pt-8 mt-10">
            <p class="text-sm text-gray-400">© 2025 EventKu. Hak Cipta Dilindungi Undang-Undang.</p>
        </div>
    </footer>

    <script>
        document.getElementById('search-form').addEventListener('submit', function(event) {
            // Mencegah form me-refresh halaman
            event.preventDefault(); 

            // Ambil nilai input
            const query = document.getElementById('search-input').value.trim();

            if (query) {
                // Encode query untuk URL
                const encodedQuery = encodeURIComponent(query);

                // Arahkan ke halaman hasil pencarian.
                // Anda harus mengganti '/events' dengan URL hasil pencarian Anda yang sebenarnya.
                window.location.href = `/events?q=${encodedQuery}`;
            } else {
                // Opsional: feedback jika input kosong
                alert('Silakan masukkan kata kunci pencarian terlebih dahulu!');
            }
        });
    </script>

</body>
</html>