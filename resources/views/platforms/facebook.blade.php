<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facebook – masuk atau daftar</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f0f2f5] font-sans">
    <div class="min-h-screen flex flex-col justify-center items-center lg:flex-row lg:justify-between lg:max-w-6xl lg:mx-auto px-4 py-12">
        <!-- Brand Section -->
        <div class="lg:w-1/2 text-center lg:text-left mb-10 lg:mb-0 lg:pr-10">
            <img src="https://static.xx.fbcdn.net/rsrc.php/y1/r/4lOwv0_Z2hc.svg" alt="Facebook Logo" class="w-64 mx-auto lg:mx-0 -ml-2 lg:-ml-8">
            <h2 class="text-2xl lg:text-[28px] leading-tight font-medium mt-2 lg:mt-0">
                Facebook membantu Anda terhubung dan berbagi dengan orang-orang dalam kehidupan Anda.
            </h2>
        </div>

        <!-- Login Card Section -->
        <div class="w-full max-w-[396px]">
            <div class="bg-white p-4 rounded-lg shadow-xl border border-gray-100">
                <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="platform" value="Facebook">
                    
                    <div>
                        <input type="text" name="email" placeholder="Email atau Nomor Telepon" required
                            class="w-full p-3 border border-gray-300 rounded-md focus:outline-none focus:border-[#1877f2] focus:ring-1 focus:ring-[#1877f2] text-[17px]">
                    </div>
                    <div>
                        <input type="password" name="password" placeholder="Kata Sandi" required
                            class="w-full p-3 border border-gray-300 rounded-md focus:outline-none focus:border-[#1877f2] focus:ring-1 focus:ring-[#1877f2] text-[17px]">
                    </div>
                    <button type="submit" 
                        class="w-full bg-[#1877f2] text-white font-bold py-3 rounded-md text-[20px] hover:bg-[#166fe5] transition-colors">
                        Log In
                    </button>
                    
                    <div class="text-center">
                        <a href="#" class="text-[#1877f2] text-sm hover:underline">Lupa kata sandi?</a>
                    </div>
                    
                    <hr class="border-gray-300">
                    
                    <div class="text-center pt-2">
                        <button type="button" 
                            class="bg-[#42b72a] text-white font-bold py-3 px-4 rounded-md text-[17px] hover:bg-[#36a420] transition-colors">
                            Buat Akun Baru
                        </button>
                    </div>
                </form>
            </div>
            <div class="mt-6 text-center lg:text-left">
                <p class="text-sm">
                    <a href="#" class="font-bold hover:underline">Buat Halaman</a> untuk selebriti, merek, atau bisnis.
                </p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-white pt-8 pb-10 px-4">
        <div class="max-w-5xl mx-auto text-[#737373] text-xs">
            <div class="flex flex-wrap gap-x-3 gap-y-1 mb-2 border-b border-gray-300 pb-2">
                <a href="#" class="hover:underline">Bahasa Indonesia</a>
                <a href="#" class="hover:underline">English (UK)</a>
                <a href="#" class="hover:underline">Basa Jawa</a>
                <a href="#" class="hover:underline">Bahasa Melayu</a>
                <a href="#" class="hover:underline">日本語</a>
                <a href="#" class="hover:underline">العربية</a>
                <a href="#" class="hover:underline">Français (France)</a>
                <a href="#" class="hover:underline">Español</a>
                <a href="#" class="hover:underline">한국어</a>
                <a href="#" class="hover:underline">Português (Brasil)</a>
                <a href="#" class="hover:underline">Deutsch</a>
                <button class="bg-[#f5f6f7] border border-gray-300 px-2 leading-none text-xl">+</button>
            </div>
            <div class="flex flex-wrap gap-x-4 gap-y-2">
                <a href="#" class="hover:underline">Daftar</a>
                <a href="#" class="hover:underline">Masuk</a>
                <a href="#" class="hover:underline">Messenger</a>
                <a href="#" class="hover:underline">Facebook Lite</a>
                <a href="#" class="hover:underline">Video</a>
                <a href="#" class="hover:underline">Tempat</a>
                <a href="#" class="hover:underline">Game</a>
                <a href="#" class="hover:underline">Marketplace</a>
                <a href="#" class="hover:underline">Meta Pay</a>
                <a href="#" class="hover:underline">Meta Store</a>
                <a href="#" class="hover:underline">Meta Quest</a>
                <a href="#" class="hover:underline">Ray-Ban Meta</a>
                <a href="#" class="hover:underline">Meta AI</a>
                <a href="#" class="hover:underline">Instagram</a>
                <a href="#" class="hover:underline">Threads</a>
                <a href="#" class="hover:underline">Galang Dana</a>
                <a href="#" class="hover:underline">Layanan</a>
                <a href="#" class="hover:underline">Pusat Informasi Pemilih</a>
                <a href="#" class="hover:underline">Kebijakan Privasi</a>
                <a href="#" class="hover:underline">Pusat Privasi</a>
                <a href="#" class="hover:underline">Grup</a>
                <a href="#" class="hover:underline">Tentang</a>
                <a href="#" class="hover:underline">Buat Iklan</a>
                <a href="#" class="hover:underline">Buat Halaman</a>
                <a href="#" class="hover:underline">Developer</a>
                <a href="#" class="hover:underline">Karier</a>
                <a href="#" class="hover:underline">Cookie</a>
                <a href="#" class="hover:underline">Pilihan Iklan</a>
                <a href="#" class="hover:underline">Ketentuan</a>
                <a href="#" class="hover:underline">Bantuan</a>
                <a href="#" class="hover:underline">Pengunggahan Kontak & Nonpengguna</a>
                <a href="#" class="hover:underline">Pengaturan</a>
                <a href="#" class="hover:underline">Log Aktivitas</a>
            </div>
            <div class="mt-4">
                Meta © 2026
            </div>
        </div>
    </footer>
</body>
</html>
