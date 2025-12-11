<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru | EventKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Konsistensi Font Poppins */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f4f8; /* Background sama dengan landing page */
        }
        /* Custom Class untuk Gradien pada Button */
        .cta-gradient {
            background-image: linear-gradient(to right, #E66C8A 0%, #CF2E2E 100%);
            transition: all 0.3s ease;
        }
        .cta-gradient:hover {
            background-image: linear-gradient(to right, #CF2E2E 0%, #E66C8A 100%);
            box-shadow: 0 10px 15px -3px rgba(230, 108, 138, 0.5), 0 4px 6px -2px rgba(230, 108, 138, 0.2);
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen text-gray-800 p-4">

    <div class="w-full max-w-lg bg-white rounded-3xl shadow-2xl p-8 md:p-12 border-t-8 border-[#0DB5BB]">
        
        <div class="text-center mb-10">
            <a href="/" class="text-4xl font-extrabold text-[#1D1145] tracking-tight">
                Event<span class="text-[#E66C8A]">Ku</span>
            </a>
            <h2 class="text-3xl font-bold mt-4 text-gray-900">Buat Akun Baru</h2>
            <p class="text-gray-500 mt-1">Daftar untuk mengakses semua event terbaik!</p>
        </div>

        <form action="proses_regis.php" method="POST" class="space-y-6">

            <div>
                <label for="full_name" class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" id="full_name" name="full_name" required 
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#0DB5BB] focus:border-[#0DB5BB] transition duration-200"
                       placeholder="Masukkan nama lengkap Anda">
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                <input type="email" id="email" name="email" required 
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#0DB5BB] focus:border-[#0DB5BB] transition duration-200"
                       placeholder="contoh@mail.com">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                <input type="password" id="password" name="password" required 
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#0DB5BB] focus:border-[#0DB5BB] transition duration-200"
                       placeholder="Minimal 8 karakter">
            </div>
            
            <div class="flex items-start">
                <input id="terms" name="terms" type="checkbox" required 
                       class="mt-1 h-4 w-4 text-[#E66C8A] border-gray-300 rounded focus:ring-[#E66C8A]">
                <label for="terms" class="ml-2 block text-sm text-gray-600">
                    Saya setuju dengan <a href="/terms" class="text-[#1D1145] hover:text-[#E66C8A] font-medium transition">Syarat & Ketentuan</a> dan <a href="/privacy" class="text-[#1D1145] hover:text-[#E66C8A] font-medium transition">Kebijakan Privasi</a>.
                </label>
            </div>

            <button type="submit" 
                    class="w-full cta-gradient text-white px-6 py-3.5 rounded-full font-bold text-lg shadow-lg transform hover:scale-[1.01] transition duration-300 uppercase tracking-wider">
                Daftar Akun EventKu
            </button>
        </form>

        <p class="mt-8 text-center text-gray-600 text-sm">
            Sudah punya akun? 
            <a href="login.php" class="text-[#E66C8A] font-semibold hover:text-[#CF2E2E] transition">Masuk di sini</a>
        </p>
    </div>

</body>
</html>