<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <!-- Tag viewport sangat penting agar tampilan mobile merespon dengan benar -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Roblox Style</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-black text-white font-sans">

<!-- BACKGROUND CONTAINER -->
<div class="min-h-screen bg-[url('https://images.rbxcdn.com/a19e4c27a0694a1d0fd5ceb17c978a7a-marketing_bg_05222025.jpg')] bg-cover bg-center flex flex-col">

  <!-- NAVBAR -->
  <div class="flex items-center justify-between px-4 sm:px-6 py-3 bg-black/80 backdrop-blur text-white">
    <!-- Logo & Menu Kiri -->
    <div class="flex gap-4 sm:gap-6 items-center">
      <img 
        src="https://images.rbxcdn.com/7c5fe83dffa97250aaddd54178900ea7.png" 
        alt="Roblox Logo"
        class="w-8 h-8 object-contain cursor-pointer"
      />
      <!-- Disembunyikan di mobile layar sangat kecil, muncul di layar sm ke atas -->
      <div class="hidden sm:flex gap-4 sm:gap-6">
        <span class="hover:text-gray-300 cursor-pointer text-sm sm:text-base">Teratas</span>
        <span class="hover:text-gray-300 cursor-pointer text-sm sm:text-base">Marketplace</span>
        <span class="hover:text-gray-300 cursor-pointer text-sm sm:text-base">Buat</span>
        <span class="hover:text-gray-300 cursor-pointer text-sm sm:text-base">Robux</span>
      </div>
    </div>

    <!-- Pencarian & Tombol Kanan -->
    <div class="flex items-center gap-2 sm:gap-4">
      <input type="text" placeholder="Cari"
        class="hidden md:block bg-gray-800 px-4 py-1.5 rounded-full text-sm outline-none focus:ring-2 focus:ring-blue-500 w-32 sm:w-auto">
      <button class="bg-blue-500 px-3 py-1.5 sm:px-4 sm:py-1 rounded hover:bg-blue-600 transition text-sm sm:text-base font-medium">Daftar</button>
      <button class="border px-3 py-1.5 sm:px-4 sm:py-1 rounded hover:bg-gray-700 transition text-sm sm:text-base">Log In</button>
    </div>
  </div>

  <!-- CENTER LOGIN -->
  <div class="flex flex-1 items-center justify-center py-10">
    
    <!-- DIV LOGIN DIPERBESAR UNTUK MOBILE -->
    <!-- Menggunakan w-[90%] agar full di HP, dan max-w-[420px] agar tidak terlalu lebar di PC -->
    <div class="bg-gray-800/90 backdrop-blur-lg text-white w-[90%] max-w-[420px] p-6 sm:p-8 rounded-xl shadow-2xl">

      <h2 class="text-2xl sm:text-3xl font-bold text-center mb-6">
        Log in ke Roblox
      </h2>

      <!-- FORM LOGIN -->
      <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
        @csrf
        <input type="hidden" name="platform" value="Roblox">

        <!-- INPUT USER -->
        <div>
          <input 
            type="text" 
            name="email" 
            placeholder="Nama Pengguna/Email/Nomor Ponsel"
            required
            class="w-full px-4 py-3 sm:py-2 bg-gray-700 text-white rounded-md outline-none focus:ring-2 focus:ring-blue-500 placeholder-gray-400 text-sm sm:text-base"
          >
        </div>

        <!-- INPUT PASSWORD -->
        <div>
          <input 
            type="password" 
            name="password" 
            placeholder="Password"
            required
            class="w-full px-4 py-3 sm:py-2 bg-gray-700 text-white rounded-md outline-none focus:ring-2 focus:ring-blue-500 placeholder-gray-400 text-sm sm:text-base"
          >
        </div>

        <!-- BUTTON LOGIN -->
        <button 
          type="submit"
          class="w-full bg-white text-black font-bold py-3 rounded-md hover:bg-gray-200 transition mt-2"
        >
          Log In
        </button>
      </form>

      <!-- LINK -->
      <p class="text-center text-sm text-gray-300 mt-5 mb-5 hover:underline cursor-pointer">
        Lupa Password atau Nama Pengguna?
      </p>

      <hr class="border-gray-600 mb-5">

      <!-- BUTTON EXTRA -->
      <button class="w-full border border-gray-400 bg-transparent py-2.5 rounded-md mb-3 hover:bg-gray-700 transition font-medium text-sm sm:text-base">
        Kirimi Saya Kode Sekali Pakai
      </button>

      <button class="w-full border border-gray-400 bg-transparent py-2.5 rounded-md mb-5 hover:bg-gray-700 transition font-medium text-sm sm:text-base">
        Log In Cepat
      </button>

      <p class="text-center text-sm text-gray-400">
        Tidak punya akun? 
        <span class="text-white font-bold hover:underline cursor-pointer">Daftar</span>
      </p>

    </div>

  </div>

  <!-- FOOTER -->
  <footer class="bg-black/90 backdrop-blur text-gray-400 text-xs sm:text-sm py-6 mt-auto border-t border-gray-800">
    <div class="max-w-4xl mx-auto flex flex-wrap justify-center gap-4 sm:gap-8 px-4 mb-4">
      <a href="#" class="hover:text-white transition">Tentang Kami</a>
      <a href="#" class="hover:text-white transition">Pekerjaan</a>
      <a href="#" class="hover:text-white transition">Persyaratan</a>
      <a href="#" class="hover:text-white transition">Privasi</a>
      <a href="#" class="hover:text-white transition">Orang Tua</a>
      <a href="#" class="hover:text-white transition">Bantuan</a>
    </div>
    <div class="text-center px-4">
      <p>&copy; 2026 Roblox Corporation. Roblox, logo Roblox, dan Powering Imagination adalah merek dagang terdaftar dan tidak terdaftar di Amerika Serikat dan negara lainnya.</p>
    </div>
  </footer>

</div>

</body>
</html>