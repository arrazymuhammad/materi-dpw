<?php
  require_once "includes/proteksi.php";
  require_once "../includes/koneksi.php";

  $id = $_GET['id'] ?? null;
  $error = [];

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = trim($_POST['deskripsi']);

    if (strlen($nama) < 3) {
      $error[] = "Nama produk minimal 3 karakter.";
    }
    if (!is_numeric($harga) || $harga < 0) {
      $error[] = "Harga harus berupa angka dan tidak boleh negatif.";
    }
    if (!is_numeric($stok) || $stok < 0) {
      $error[] = "Stok harus berupa angka dan tidak boleh negatif.";
    }
    if (strlen($deskripsi) < 10) {
      $error[] = "Deskripsi minimal 10 karakter.";
    }

    if (empty($error)) {
      $stmt = $pdo->prepare("UPDATE produk SET nama = ?, kategori = ?, harga = ?, stok = ?, deskripsi = ? WHERE id = ?");
      $stmt->execute([$nama, $kategori, $harga, $stok, $deskripsi, $id]);

      header("Location: produk.php?sukses=ubah");
      exit;
    }
  }

  $stmt = $pdo->prepare("SELECT * FROM produk WHERE id = ?");
  $stmt->execute([$id]);
  $produk = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$produk) {
    die("Produk tidak ditemukan. <a href='produk.php'>Kembali ke Daftar Produk</a>");
  }

  $judul_halaman = "Edit Produk";
  $halaman_aktif = "produk";
  require_once "includes/header.php";
?>

      <h1 class="text-2xl font-bold mb-6">Edit Produk</h1>

      <?php if (!empty($error)): ?>
        <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 rounded-lg p-4 mb-4">
          <ul class="list-disc pl-5 m-0">
            <?php foreach ($error as $pesan): ?>
              <li><?php echo $pesan; ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 max-w-2xl">
        <form action="edit-produk.php?id=<?php echo $produk['id']; ?>" method="POST" class="flex flex-col gap-4">

          <p>
            <label for="nama" class="block font-semibold mb-1">Nama Produk</label><br>
            <input type="text" id="nama" name="nama" required minlength="3" value="<?php echo $produk['nama']; ?>"
              class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
          </p>

          <p>
            <label for="kategori" class="block font-semibold mb-1">Kategori</label><br>
            <select id="kategori" name="kategori" required
              class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
              <option value="Kopi Susu" <?php echo ($produk['kategori'] === 'Kopi Susu') ? 'selected' : ''; ?>>Kopi Susu</option>
              <option value="Kopi Hitam" <?php echo ($produk['kategori'] === 'Kopi Hitam') ? 'selected' : ''; ?>>Kopi Hitam</option>
              <option value="Non-Kopi" <?php echo ($produk['kategori'] === 'Non-Kopi') ? 'selected' : ''; ?>>Non-Kopi</option>
              <option value="Snack" <?php echo ($produk['kategori'] === 'Snack') ? 'selected' : ''; ?>>Snack</option>
            </select>
          </p>

          <p>
            <label for="harga" class="block font-semibold mb-1">Harga (Rp)</label><br>
            <input type="number" id="harga" name="harga" required min="0" step="500" value="<?php echo $produk['harga']; ?>"
              class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
          </p>

          <p>
            <label for="stok" class="block font-semibold mb-1">Stok</label><br>
            <input type="number" id="stok" name="stok" required min="0" value="<?php echo $produk['stok']; ?>"
              class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
          </p>

          <p>
            <label for="deskripsi" class="block font-semibold mb-1">Deskripsi</label><br>
            <textarea id="deskripsi" name="deskripsi" rows="3" required minlength="10"
              class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary"><?php echo $produk['deskripsi']; ?></textarea>
          </p>

          <p>
            <label for="gambar" class="block font-semibold mb-1">Ganti Gambar (kosongkan jika tidak diubah)</label><br>
            <img src="../<?php echo $produk['gambar']; ?>" alt="Gambar produk saat ini" class="w-20 h-20 object-cover rounded mb-2">
            <input type="file" id="gambar" name="gambar" accept="image/*"
              class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2">
            <span class="text-sm text-gray-500 dark:text-gray-400">Upload gambar sungguhan di luar cakupan semester ini.</span>
          </p>

          <p class="flex gap-3">
            <button type="submit" class="bg-primary text-white px-4 py-2 rounded-lg transition-colors duration-200 hover:bg-secondary">Simpan Perubahan</button>
            <a href="produk.php" class="bg-gray-200 dark:bg-gray-700 px-4 py-2 rounded-lg transition-colors duration-200 hover:bg-gray-300 dark:hover:bg-gray-600 inline-block">Batal</a>
          </p>

        </form>
      </div>

<?php require_once "includes/footer.php"; ?>
