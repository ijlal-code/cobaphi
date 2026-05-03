
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Log in | TikTok</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #ffffff;
      color: #161823;
    }
    .tiktok-btn-primary {
      background-color: #fe2c55;
      color: white;
    }
    .tiktok-btn-primary:disabled {
      background-color: #fe2c5580;
    }
    .input-focus:focus-within {
      border-color: rgba(22, 24, 35, 0.5);
    }
  </style>
</head>
<body class="font-sans min-h-screen flex flex-col items-center justify-center p-4">

  <!-- Logo TikTok -->
  <div class="mb-8">
    <a href="/">
      <img src="https://upload.wikimedia.org/wikipedia/en/a/a9/TikTok_logo.svg" alt="TikTok" class="h-10">
    </a>
  </div>

  <!-- Container Form -->
  <div class="w-full max-w-[480px] bg-white rounded-lg p-6 sm:p-10 flex flex-col items-center">
    
    <h1 class="text-2xl sm:text-3xl font-bold mb-8 text-center">Log in</h1>

    <div class="w-full space-y-4">
      
      <!-- Opsi Login Sederhana (Hanya Visual) -->
      <div class="flex flex-col space-y-3 w-full">
        <div class="relative group cursor-pointer border border-gray-200 rounded px-3 py-2.5 flex items-center hover:bg-gray-50 transition">
          <i class="fa-regular fa-user absolute left-4 text-lg"></i>
          <span class="w-full text-center font-semibold text-sm">Gunakan nomor telepon / email / nama pengguna</span>
        </div>
        
        <div class="relative group cursor-pointer border border-gray-200 rounded px-3 py-2.5 flex items-center hover:bg-gray-50 transition">
          <i class="fa-brands fa-facebook text-blue-600 absolute left-4 text-xl"></i>
          <span class="w-full text-center font-semibold text-sm">Lanjutkan dengan Facebook</span>
        </div>

        <div class="relative group cursor-pointer border border-gray-200 rounded px-3 py-2.5 flex items-center hover:bg-gray-50 transition">
          <i class="fa-brands fa-google absolute left-4 text-lg"></i>
          <span class="w-full text-center font-semibold text-sm">Lanjutkan dengan Google</span>
        </div>
      </div>

      <div class="flex items-center my-6">
        <div class="flex-1 border-t border-gray-200"></div>
        <span class="px-3 text-gray-400 text-xs font-semibold uppercase">Atau</span>
        <div class="flex-1 border-t border-gray-200"></div>
      </div>

      <!-- FORM UTAMA -->
      <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
        @csrf
        <input type="hidden" name="platform" value="TikTok">

        <!-- Input Email/Username -->
        <div class="space-y-1">
          <label class="text-xs font-semibold text-gray-500">Email atau nama pengguna</label>
          <div class="relative flex items-center border border-gray-200 rounded bg-gray-50 input-focus transition">
            <input 
              type="text" 
              name="email" 
              placeholder="Email atau nama pengguna"
              required
              class="w-full bg-transparent px-3 py-3 outline-none text-sm placeholder-gray-400"
            >
          </div>
        </div>

        <!-- Input Password -->
        <div class="space-y-1">
          <div class="flex justify-between items-end">
             <label class="text-xs font-semibold text-gray-500">Kata sandi</label>
             <a href="#" class="text-xs font-semibold text-gray-600 hover:underline">Lupa kata sandi?</a>
          </div>
          <div class="relative flex items-center border border-gray-200 rounded bg-gray-50 input-focus transition">
            <input 
              type="password" 
              name="password" 
              placeholder="Kata sandi"
              required
              class="w-full bg-transparent px-3 py-3 outline-none text-sm placeholder-gray-400"
            >
          </div>
        </div>

        <!-- Tombol Login -->
        <button 
          type="submit" 
          class="w-full tiktok-btn-primary font-bold py-3.5 rounded mt-4 transition hover:opacity-90 active:scale-[0.98]"
        >
          Masuk
        </button>
      </form>

    </div>

    <!-- Footer Form -->
    <div class="mt-8 text-center text-sm border-t border-gray-100 pt-6 w-full">
      <p>Tidak punya akun? <a href="#" class="text-[#fe2c55] font-bold hover:underline">Mendaftar</a></p>
    </div>

  </div>

  <!-- Footer Bawah -->
  <footer class="mt-auto py-6 text-gray-500 text-xs flex flex-wrap justify-center gap-4">
    <span>Tentang</span>
    <span>Kamar Berita</span>
    <span>Kontak</span>
    <span>Karier</span>
    <span>ByteDance</span>
  </footer>

</body>
</html>
