<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Akun Anda | EventKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Konsistensi Font Poppins */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f4f8; 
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

    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-8 md:p-12 border-t-8 border-[#1D1145]">
        
        <div class="text-center mb-10">
            <a href="/" class="text-4xl font-extrabold text-[#1D1145] tracking-tight">
                Event<span class="text-[#E66C8A]">Ku</span>
            </a>
            <h2 class="text-3xl font-bold mt-4 text-gray-900">Selamat Datang Kembali</h2>
            <p class="text-gray-500 mt-1">Masuk untuk melanjutkan pembelian tiket Anda.</p>
        </div>

        <form action="proses_login.php" method="POST" class="space-y-6">

            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                <input type="email" id="email" name="email" required 
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#0DB5BB] focus:border-[#0DB5BB] transition duration-200"
                       placeholder="Masukkan email Anda">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                <input type="password" id="password" name="password" required 
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#0DB5BB] focus:border-[#0DB5BB] transition duration-200"
                       placeholder="Password">
            </div>
            
            <div class="flex items-center justify-between pt-2">
                <div class="flex items-center">
                    <input id="remember_me" name="remember_me" type="checkbox" 
                           class="h-4 w-4 text-[#E66C8A] border-gray-300 rounded focus:ring-[#E66C8A]">
                    <label for="remember_me" class="ml-2 block text-sm text-gray-700">
                        Ingat Saya
                    </label>
                </div>
                
                <a href="/forgot-password" class="text-sm font-semibold text-[#0DB5BB] hover:text-[#1D1145] transition">
                    Lupa Password?
                </a>
            </div>

            <button type="submit" 
                    class="w-full cta-gradient text-white px-6 py-3.5 rounded-full font-bold text-lg shadow-lg transform hover:scale-[1.01] transition duration-300 uppercase tracking-wider">
                Masuk ke Akun
            </button>

        </form>

        <p class="mt-8 text-center text-gray-600 text-sm">
            Belum punya akun? 
            <a href="regis.php" class="text-[#E66C8A] font-semibold hover:text-[#CF2E2E] transition">Daftar sekarang</a>
        </p>
    </div>

</body>
</html>