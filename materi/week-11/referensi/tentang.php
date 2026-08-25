<?php
  $judul_halaman = "Tentang Kami";
  $halaman_aktif = "tentang";
  require_once "includes/header.php";
?>

    <nav aria-label="Breadcrumb" class="text-sm text-gray-500 dark:text-gray-400 mb-6">
      <a href="index.php" class="hover:underline">Beranda</a> / <span aria-current="page" class="text-gray-800 dark:text-gray-200 font-medium">Tentang Kami</span>
    </nav>

    <h1 class="text-3xl font-bold text-primary dark:text-secondary mb-6">Tentang Kedai Kopi Nusantara</h1>

    <section class="mb-10">
      <h2 class="text-2xl font-semibold mb-3">Cerita Kami</h2>
      <p class="text-gray-700 dark:text-gray-300 mb-3">Kedai Kopi Nusantara dimulai tahun 2020 dari kecintaan pendirinya pada kopi lokal Kalimantan Barat. Berawal dari kedai kecil di pinggir jalan, kini kami melayani ratusan pelanggan setia setiap harinya di jantung kota Ketapang.</p>
      <p class="text-gray-700 dark:text-gray-300">Kami percaya kopi terbaik datang dari kolaborasi erat dengan petani lokal — setiap cangkir yang kami sajikan adalah hasil kerja sama yang saling menguntungkan.</p>
    </section>

    <section class="mb-10">
      <h2 class="text-2xl font-semibold mb-3">Nilai yang Kami Pegang</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="text-center p-4">
          <div class="text-4xl mb-2">🌱</div>
          <h3 class="font-semibold mb-1">Berkelanjutan</h3>
          <p class="text-sm text-gray-600 dark:text-gray-400">Biji kopi bersumber langsung dari petani lokal dengan harga adil.</p>
        </div>
        <div class="text-center p-4">
          <div class="text-4xl mb-2">☕</div>
          <h3 class="font-semibold mb-1">Kualitas</h3>
          <p class="text-sm text-gray-600 dark:text-gray-400">Setiap biji kopi dipilih dan diproses dengan standar ketat.</p>
        </div>
        <div class="text-center p-4">
          <div class="text-4xl mb-2">🤝</div>
          <h3 class="font-semibold mb-1">Komunitas</h3>
          <p class="text-sm text-gray-600 dark:text-gray-400">Ruang nyaman untuk berkumpul dan bekerja bersama.</p>
        </div>
      </div>
    </section>

    <section>
      <h2 class="text-2xl font-semibold mb-4">Perjalanan Kami</h2>
      <ol class="border-l-2 border-secondary pl-6 space-y-6">
        <li>
          <p class="font-semibold m-0">2020</p>
          <p class="text-gray-600 dark:text-gray-400 m-0">Kedai pertama dibuka di pinggir jalan Ketapang.</p>
        </li>
        <li>
          <p class="font-semibold m-0">2022</p>
          <p class="text-gray-600 dark:text-gray-400 m-0">Pindah ke lokasi permanen di Jl. Merdeka.</p>
        </li>
        <li>
          <p class="font-semibold m-0">2026</p>
          <p class="text-gray-600 dark:text-gray-400 m-0">Melayani ratusan pelanggan setiap hari.</p>
        </li>
      </ol>
    </section>

<?php require_once "includes/footer.php"; ?>
