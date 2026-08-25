<?php
  $judul_halaman = "Kopi Susu Gula Aren";
  $halaman_aktif = "";
  require_once "includes/functions.php";
  require_once "includes/header.php";
?>

    <nav aria-label="Breadcrumb" class="text-sm text-gray-500 dark:text-gray-400 mb-6">
      <ol class="list-none flex gap-2 m-0 p-0">
        <li><a href="index.php" class="hover:underline">Beranda</a></li>
        <li aria-hidden="true">/</li>
        <li><a href="katalog.php" class="hover:underline">Menu</a></li>
        <li aria-hidden="true">/</li>
        <li aria-current="page" class="text-gray-800 dark:text-gray-200 font-medium">Kopi Susu Gula Aren</li>
      </ol>
    </nav>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <img src="assets/img/kopi-susu-gula-aren.svg" alt="Segelas kopi susu gula aren dengan es batu di gelas plastik bening" class="w-full rounded-lg shadow-md">

      <div>
        <h1 class="text-3xl font-bold text-primary dark:text-secondary mb-2">Kopi Susu Gula Aren</h1>
        <p class="text-2xl font-semibold mb-4"><?php echo formatRupiah(18000); ?></p>
        <p class="text-gray-700 dark:text-gray-300 mb-4">Espresso premium dipadukan dengan susu segar dan gula aren asli dari petani lokal Ketapang. Rasa manis alami, tidak terlalu manis, cocok diminum panas maupun dingin.</p>

        <a href="kontak.php" class="inline-block bg-primary text-white px-6 py-3 rounded-lg transition-colors duration-200 hover:bg-secondary">Pesan Sekarang</a>
      </div>
    </div>

    <section class="mt-12">
      <div class="flex border-b border-gray-200 dark:border-gray-700">
        <button class="tab-btn active px-4 py-2 font-semibold border-b-2 border-primary text-primary" data-tab="deskripsi">Deskripsi</button>
        <button class="tab-btn px-4 py-2 font-semibold text-gray-500" data-tab="spesifikasi">Spesifikasi</button>
        <button class="tab-btn px-4 py-2 font-semibold text-gray-500" data-tab="ulasan">Ulasan</button>
      </div>

      <div class="tab-content" id="tab-deskripsi">
        <p class="p-4 text-gray-700 dark:text-gray-300">Espresso premium dipadukan dengan susu segar dan gula aren asli dari petani lokal Ketapang. Rasa manis alami, tidak terlalu manis, cocok diminum panas maupun dingin.</p>
      </div>
      <div class="tab-content hidden" id="tab-spesifikasi">
        <dl class="p-4">
          <dt class="font-semibold">Kategori</dt>
          <dd class="mb-2 text-gray-600 dark:text-gray-400">Kopi Susu</dd>
          <dt class="font-semibold">Ukuran Tersedia</dt>
          <dd class="text-gray-600 dark:text-gray-400">Regular (250ml) / Large (350ml)</dd>
        </dl>
      </div>
      <div class="tab-content hidden" id="tab-ulasan">
        <p class="p-4 text-gray-700 dark:text-gray-300">⭐⭐⭐⭐⭐ "Enak banget, langganan tiap pagi!" — Budi Santoso</p>
      </div>
    </section>

    <section class="mt-12">
      <h2 class="text-2xl font-semibold mb-4">Pertanyaan Umum</h2>

      <div class="accordion-eksklusif">
      <div class="border rounded-lg overflow-hidden mb-2">
        <button class="accordion-toggle w-full text-left p-4 bg-gray-100 dark:bg-gray-700 font-semibold flex justify-between items-center">
          Apakah kopi bisa dibungkus untuk dibawa pulang?
          <span class="accordion-icon">▼</span>
        </button>
        <div class="accordion-content hidden p-4 text-gray-600 dark:text-gray-400">
          Tentu bisa! Kami menyediakan kemasan take-away untuk semua menu.
        </div>
      </div>

      <div class="border rounded-lg overflow-hidden mb-2">
        <button class="accordion-toggle w-full text-left p-4 bg-gray-100 dark:bg-gray-700 font-semibold flex justify-between items-center">
          Apakah tersedia menu tanpa gula?
          <span class="accordion-icon">▼</span>
        </button>
        <div class="accordion-content hidden p-4 text-gray-600 dark:text-gray-400">
          Ya, hampir semua menu kopi bisa dipesan tanpa gula tambahan.
        </div>
      </div>

      <div class="border rounded-lg overflow-hidden mb-2">
        <button class="accordion-toggle w-full text-left p-4 bg-gray-100 dark:bg-gray-700 font-semibold flex justify-between items-center">
          Berapa lama masa simpan kopi susu gula aren ini?
          <span class="accordion-icon">▼</span>
        </button>
        <div class="accordion-content hidden p-4 text-gray-600 dark:text-gray-400">
          Paling nikmat dikonsumsi segera setelah dibuat, maksimal 2 jam untuk kualitas terbaik.
        </div>
      </div>
      </div>
    </section>

<?php require_once "includes/footer.php"; ?>
