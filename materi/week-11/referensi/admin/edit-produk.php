<?php
  $judul_halaman = "Edit Produk";
  $halaman_aktif = "produk";
  require_once "includes/header.php";
?>

      <h1 class="text-2xl font-bold mb-6">Edit Produk</h1>

      <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 max-w-2xl">
        <form action="#" method="POST" class="flex flex-col gap-4">

          <p>
            <label for="nama" class="block font-semibold mb-1">Nama Produk</label><br>
            <input type="text" id="nama" name="nama" required minlength="3" value="Kopi Susu Gula Aren"
              class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
          </p>

          <p>
            <label for="kategori" class="block font-semibold mb-1">Kategori</label><br>
            <select id="kategori" name="kategori" required
              class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
              <option value="kopi-susu" selected>Kopi Susu</option>
              <option value="kopi-hitam">Kopi Hitam</option>
              <option value="non-kopi">Non-Kopi</option>
              <option value="snack">Snack</option>
            </select>
          </p>

          <p>
            <label for="harga" class="block font-semibold mb-1">Harga (Rp)</label><br>
            <input type="number" id="harga" name="harga" required min="0" step="500" value="18000"
              class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
          </p>

          <p>
            <label for="deskripsi" class="block font-semibold mb-1">Deskripsi</label><br>
            <textarea id="deskripsi" name="deskripsi" rows="3" required minlength="10"
              class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">Espresso premium dipadukan dengan susu segar dan gula aren asli.</textarea>
          </p>

          <p>
            <label for="gambar" class="block font-semibold mb-1">Ganti Gambar (kosongkan jika tidak diubah)</label><br>
            <img src="../assets/img/kopi-susu-gula-aren.svg" alt="Gambar produk saat ini" class="w-20 h-20 object-cover rounded mb-2">
            <input type="file" id="gambar" name="gambar" accept="image/*"
              class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2">
          </p>

          <p class="flex gap-3">
            <button type="submit" class="bg-primary text-white px-4 py-2 rounded-lg transition-colors duration-200 hover:bg-secondary">Simpan Perubahan</button>
            <a href="produk.php" class="bg-gray-200 dark:bg-gray-700 px-4 py-2 rounded-lg transition-colors duration-200 hover:bg-gray-300 dark:hover:bg-gray-600 inline-block">Batal</a>
          </p>

        </form>
      </div>

<?php require_once "includes/footer.php"; ?>
