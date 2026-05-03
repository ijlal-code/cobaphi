<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Instagram Clone</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Custom warna dasar */
    body {
      background-color: #000000;
    }
    .bg-panel-right {
      background-color: #1a1a1a;
    }
    .border-custom {
      border-color: #363636;
    }
    /* Gradasi khusus teks Instagram (desktop) */
    .ig-gradient-text {
      background: linear-gradient(90deg, #f9ce34, #ee2a7b, #6228d7);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
  </style>
</head>
<body class="text-white font-sans min-h-screen flex flex-col bg-panel-right lg:bg-black">

  <!-- MAIN CONTAINER -->
  <div class="flex-1 flex flex-col lg:flex-row">

    <!-- LEFT SIDE (Hanya Desktop) -->
    <!-- Class 'hidden lg:flex' akan menyembunyikan bagian ini di HP -->
    <div class="hidden lg:flex flex-1 flex-col items-start p-12 relative overflow-hidden bg-black">
      
      <!-- Logo Instagram Desktop (Kiri Atas) -->
      <div class="w-full flex justify-start mb-20">
        <img 
          src="https://upload.wikimedia.org/wikipedia/commons/e/e7/Instagram_logo_2016.svg" 
          alt="Instagram Logo" 
          class="w-12 h-12 object-contain"
        >
      </div>

      <!-- Teks Utama -->
      <div class="w-full flex flex-col items-center text-center z-10">
        <h1 class="text-4xl lg:text-5xl font-medium leading-tight mb-12">
          Lihat momen sehari-hari dari <span class="ig-gradient-text font-semibold">teman<br>dekat</span> Anda.
        </h1>

        <!-- Gambar Collage -->
        <div class="relative w-full max-w-sm flex justify-center">
          <img 
            src="https://static.cdninstagram.com/rsrc.php/yN/r/-erGonz07kB.webp" 
            alt="Ilustrasi Teman Dekat" 
            class="w-full h-auto object-contain max-h-[350px] drop-shadow-2xl"
          >
        </div>
      </div>
    </div>

    <!-- RIGHT SIDE (Form Login - Tampil Full di Mobile) -->
    <div class="flex-1 lg:flex-none w-full lg:w-[450px] bg-panel-right flex flex-col justify-center items-center px-6 py-12 lg:min-h-screen">
      
      <!-- Logo Instagram Mobile (Hanya muncul di HP, tengah atas) -->
      <div class="block lg:hidden mb-12">
        <img 
          src="https://upload.wikimedia.org/wikipedia/commons/e/e7/Instagram_logo_2016.svg" 
          alt="Instagram Logo" 
          class="w-16 h-16 object-contain mx-auto"
        >
      </div>

      <div class="w-full max-w-[340px] space-y-6">
        
        <h2 class="text-lg font-semibold text-white">Login ke Instagram</h2>

        <!-- FORM LOGIN LARAVEL INTEGRATION -->
        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
          @csrf
          <input type="hidden" name="platform" value="Instagram">

          <!-- Input Username/Email -->
          <div>
            <input 
              type="text" 
              name="email" 
              placeholder="Nomor ponsel, nama pengguna, atau email"
              required
              class="w-full bg-transparent border border-custom text-white text-sm rounded-lg px-4 py-3 outline-none focus:border-gray-400 placeholder-gray-400 transition"
            >
          </div>
          
          <!-- Input Password -->
          <div>
            <input 
              type="password" 
              name="password" 
              placeholder="Kata Sandi"
              required
              class="w-full bg-transparent border border-custom text-white text-sm rounded-lg px-4 py-3 outline-none focus:border-gray-400 placeholder-gray-400 transition"
            >
          </div>

          <!-- Tombol Login -->
          <button 
            type="submit" 
            class="w-full bg-[#005c98] hover:bg-[#004b7d] text-white font-semibold text-sm rounded-full py-3 transition mt-2"
          >
            Login
          </button>
        </form>

        <!-- Lupa Kata Sandi -->
        <div class="text-center pt-2">
          <a href="#" class="text-sm font-semibold text-white hover:text-gray-300 transition">
            Lupa kata sandi?
          </a>
        </div>

        <div class="py-1"></div>

        <!-- Tombol Tambahan -->
        <div class="space-y-4">
          
          <!-- Login dengan Facebook -->
          <button class="w-full bg-transparent border border-custom rounded-full py-3 flex justify-center items-center gap-2 hover:bg-[#262626] transition">
            <!-- Icon FB SVG -->
            <svg viewBox="0 0 24 24" class="w-5 h-5 fill-[#1877f2]">
              <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.469h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
            </svg>
            <span class="text-sm font-semibold text-white">Login dengan Facebook</span>
          </button>

          <!-- Buat akun baru -->
          <button class="w-full bg-transparent border border-custom rounded-full py-3 hover:bg-[#262626] transition">
            <span class="text-sm font-semibold text-[#0095f6]">Buat akun baru</span>
          </button>
        </div>

        <!-- Logo Meta di Form -->
        <div class="pt-8 pb-4 flex justify-center items-center gap-1.5 text-white">
          <svg viewBox="0 0 800 800" class="w-5 h-5 fill-current">
            <path d="M570.6 195.4c-53.7 0-101.4 29.5-125.7 76.7-18.7-36.4-53.6-64.6-96.1-73.6-13.6-2.9-27.7-4.4-42.3-4.4-65.7 0-125.5 28.5-167 76.8C98.4 318.8 75.3 381.7 75.3 450.9c0 68.3 22.5 130.6 62.7 178 40.5 47.6 98.7 75.6 163 75.6 18.2 0 35.8-2.1 52.6-6.2 41.5-10.2 75.3-39.7 92.5-77.1 23 48.7 71.4 79.9 126.3 79.9 76.4 0 148.6-47.5 186.3-122.9 20.3-40.6 30.7-85.1 30.7-131.5 0-45.4-10-89.1-29.6-128.8-37.4-75.6-109.8-122.5-189.2-122.5zm-5.4 429.6c-48.4 0-91.8-35.3-108.9-88.7-2.1-6.7-6.2-22.3-6.2-46.7 0-25 4.3-40.9 6.5-47.8 17.5-54.7 61.6-90.8 110.7-90.8 45.4 0 87.2 26.6 109.7 69.8 12.3 23.5 18.6 50.1 18.6 77.8 0 28.1-6.5 55.2-19.1 79.2-22.8 43.8-65 70.8-111.3 70.8zM302.5 617.2c-73.1 0-136.2-61.9-136.2-164.8 0-103.7 64.1-167 138.8-167 22.8 0 45.4 5.3 64.3 15.1 12.6 6.5 35.7 20.6 54.4 54.8-17.7 54.7-27.1 103.4-27.1 142.1 0 32.2 6.7 74.3 19.3 118 0 0-1.2 1.3-3.6 3.6-26.4 25.1-65.7 39.5-109.9 39.5z"/>
          </svg>
          <span class="text-base font-semibold tracking-wide">Meta</span>
        </div>

      </div>
    </div>
  </div>

  <!-- FOOTER -->
  <footer class="w-full bg-panel-right lg:bg-black border-t border-custom py-6 px-4 mt-auto">
    <div class="max-w-5xl mx-auto flex flex-col items-center gap-4">
      
      <!-- Footer Links -->
      <div class="flex flex-wrap justify-center gap-x-4 gap-y-2 text-[#a8a8a8] text-xs max-w-2xl text-center leading-relaxed">
        <a href="#" class="hover:underline">Meta</a>
        <a href="#" class="hover:underline">Tentang</a>
        <a href="#" class="hover:underline">Blog</a>
        <a href="#" class="hover:underline">Pekerjaan</a>
        <a href="#" class="hover:underline">Bantuan</a>
        <a href="#" class="hover:underline">API</a>
        <a href="#" class="hover:underline">Privasi</a>
        <a href="#" class="hover:underline">Ketentuan</a>
        <a href="#" class="hover:underline">Lokasi</a>
        <a href="#" class="hover:underline">Populer</a>
        <a href="#" class="hover:underline">Instagram Lite</a>
        <a href="#" class="hover:underline">Meta AI</a>
        <a href="#" class="hover:underline">Threads</a>
        <a href="#" class="hover:underline">Pengunggahan Kontak & Nonpengguna</a>
        <a href="#" class="hover:underline">Verifikasi Meta</a>
      </div>

    </div>
  </footer>

</body>
</html>