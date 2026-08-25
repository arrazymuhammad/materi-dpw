<?php
  $judul_halaman = "Tambah Produk";
  $halaman_aktif = "produk";
  require_once "includes/header.php";
?>

      <h1 class="text-2xl font-bold mb-6">Tambah Produk Baru</h1>

      <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 max-w-2xl">
        <form action="#" method="POST" class="flex flex-col gap-4">

          <p>
            <label for="nama" class="block font-semibold mb-1">Nama Produk</label><br>
            <input type="text" id="nama" name="nama" required minlength="3" placeholder="contoh: Kopi Susu Gula Aren"
              class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
          </p>

          <p>
            <label for="kategori" class="block font-semibold mb-1">Kategori</label><br>
            <select id="kategori" name="kategori" required
              class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
              <option value="">-- Pilih Kategori --</option>
              <option value="kopi-susu">Kopi Susu</option>
              <option value="kopi-hitam">Kopi Hitam</option>
              <option value="non-kopi">Non-Kopi</option>
              <option value="snack">Snack</option>
            </select>
          </p>

          <p>
            <label for="harga" class="block font-semibold mb-1">Harga (Rp)</label><br>
            <input type="number" id="harga" name="harga" required min="0" step="500" placeholder="contoh: 18000"
              class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
          </p>

          <p>
            <label for="deskripsi" class="block font-semibold mb-1">Deskripsi</label><br>
            <textarea id="deskripsi" name="deskripsi" rows="3" required minlength="10"
              class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
          </p>

          <p>
            <label for="gambar" class="block font-semibold mb-1">Gambar Produk</label><br>
            <input type="file" id="gambar" name="gambar" accept="image/*"
              class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2">
          </p>

          <p class="flex gap-3">
            <button type="submit" class="bg-primary text-white px-4 py-2 rounded-lg transition-colors duration-200 hover:bg-secondary">Simpan Produk</button>
            <a href="produk.php" class="bg-gray-200 dark:bg-gray-700 px-4 py-2 rounded-lg transition-colors duration-200 hover:bg-gray-300 dark:hover:bg-gray-600 inline-block">Batal</a>
          </p>

        </form>
      </div>

<?php require_once "includes/footer.php"; ?>
