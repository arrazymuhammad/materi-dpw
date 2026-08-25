<?php
  require_once "includes/proteksi.php";
  $judul_halaman = "Dashboard";
  $halaman_aktif = "dashboard";
  require_once "../includes/koneksi.php";
  require_once "../includes/functions.php";
  require_once "../includes/data-produk.php";
  require_once "includes/header.php";

  $total_produk = count($data_produk);

  $total_habis = 0;
  foreach ($data_produk as $produk) {
    if (tentukanStatusStok($produk['stok']) === "Habis") {
      $total_habis++;
    }
  }

  $stmt_kategori = $pdo->query("SELECT COUNT(DISTINCT kategori) AS jumlah FROM produk");
  $total_kategori = $stmt_kategori->fetch(PDO::FETCH_ASSOC)['jumlah'];
?>

      <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 flex items-center gap-4">
          <div class="text-3xl">☕</div>
          <div>
            <p class="text-gray-500 dark:text-gray-400 text-sm mb-1">Total Produk</p>
            <p class="text-2xl font-bold text-primary dark:text-secondary"><?php echo $total_produk; ?></p>
          </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 flex items-center gap-4">
          <div class="text-3xl">⚠️</div>
          <div>
            <p class="text-gray-500 dark:text-gray-400 text-sm mb-1">Stok Habis</p>
            <p class="text-2xl font-bold text-red-600 dark:text-red-400"><?php echo $total_habis; ?></p>
          </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 flex items-center gap-4">
          <div class="text-3xl">🏷️</div>
          <div>
            <p class="text-gray-500 dark:text-gray-400 text-sm mb-1">Kategori Produk</p>
            <p class="text-2xl font-bold text-primary dark:text-secondary"><?php echo $total_kategori; ?></p>
          </div>
        </div>
      </div>

      <p class="text-gray-600 dark:text-gray-400">Selamat datang kembali! Kelola daftar produk kalian lewat menu <a href="produk.php" class="text-primary dark:text-secondary hover:underline font-semibold">Produk</a> di sidebar.</p>

<?php require_once "includes/footer.php"; ?>
