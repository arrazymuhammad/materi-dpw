<!DOCTYPE html>
<!-- Proyek Referensi Dosen — Kedai Kopi Nusantara — Minggu 11 (PHP Templating) -->
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $judul_halaman; ?> — Kedai Kopi Nusantara</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            primary: '#6f4e37',
            secondary: '#c9a876',
          }
        }
      }
    }
  </script>
</head>
<body class="bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">

  <a href="#konten-utama" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 bg-primary text-white px-4 py-2 rounded-lg z-50">Lompat ke konten utama</a>

  <header class="bg-primary dark:bg-gray-800 text-white p-4 md:p-6 relative">
    <div class="max-w-4xl mx-auto flex justify-between items-center">
      <p class="text-xl font-bold m-0">Kedai Kopi Nusantara</p>

      <div class="flex items-center gap-3">
        <button id="btn-dark-mode" aria-label="Ganti tema gelap/terang" class="text-xl">🌙</button>
        <button id="btn-menu-mobile" aria-label="Buka menu navigasi" aria-expanded="false" class="md:hidden text-2xl">☰</button>

        <nav id="nav-menu" aria-label="Navigasi utama" class="hidden md:block absolute md:static top-16 left-0 right-0 bg-primary dark:bg-gray-800 md:bg-transparent p-4 md:p-0">
          <ul class="list-none m-0 p-0 flex flex-col md:flex-row gap-2 md:gap-4">
            <li><a href="index.php" class="text-white no-underline hover:underline block py-2 md:py-0 <?php echo ($halaman_aktif === 'beranda') ? 'font-bold underline' : ''; ?>">Beranda</a></li>
            <li><a href="katalog.php" class="text-white no-underline hover:underline block py-2 md:py-0 <?php echo ($halaman_aktif === 'katalog') ? 'font-bold underline' : ''; ?>">Menu</a></li>
            <li><a href="tentang.php" class="text-white no-underline hover:underline block py-2 md:py-0 <?php echo ($halaman_aktif === 'tentang') ? 'font-bold underline' : ''; ?>">Tentang</a></li>
            <li><a href="kontak.php" class="text-white no-underline hover:underline block py-2 md:py-0 <?php echo ($halaman_aktif === 'kontak') ? 'font-bold underline' : ''; ?>">Kontak</a></li>
          </ul>
        </nav>
      </div>
    </div>
  </header>

  <main id="konten-utama" class="max-w-4xl mx-auto px-4 py-8 md:py-12">
