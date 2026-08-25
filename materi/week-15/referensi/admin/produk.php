<?php
  require_once "includes/proteksi.php";
  $judul_halaman = "Produk";
  $halaman_aktif = "produk";
  require_once "../includes/koneksi.php";
  require_once "../includes/functions.php";
  require_once "../includes/data-produk.php";
  require_once "includes/header.php";
?>

      <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
        <h1 class="text-2xl font-bold m-0">Daftar Produk</h1>
        <a href="tambah-produk.php" class="bg-primary text-white px-4 py-2 rounded-lg transition-colors duration-200 hover:bg-secondary inline-block">+ Tambah Produk</a>
      </div>

      <?php if (isset($_GET['sukses'])): ?>
        <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 rounded-lg p-4 mb-4">
          <?php if ($_GET['sukses'] === 'tambah'): ?>
            Produk baru berhasil ditambahkan!
          <?php elseif ($_GET['sukses'] === 'ubah'): ?>
            Produk berhasil diperbarui!
          <?php elseif ($_GET['sukses'] === 'hapus'): ?>
            Produk berhasil dihapus!
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-x-auto">
        <table class="w-full border-collapse">
          <caption class="sr-only">Daftar Produk Kedai Kopi Nusantara</caption>
          <thead>
            <tr class="bg-gray-100 dark:bg-gray-700">
              <th scope="col" class="text-left p-3 font-semibold">Gambar</th>
              <th scope="col" class="text-left p-3 font-semibold">Nama Produk</th>
              <th scope="col" class="text-left p-3 font-semibold">Kategori</th>
              <th scope="col" class="text-left p-3 font-semibold">Harga</th>
              <th scope="col" class="text-left p-3 font-semibold">Status</th>
              <th scope="col" class="text-left p-3 font-semibold">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($data_produk as $produk): ?>
              <?php $status = tentukanStatusStok($produk['stok']); ?>
              <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50">
                <td class="p-3"><img src="../<?php echo $produk['gambar']; ?>" alt="<?php echo $produk['nama']; ?>" class="w-12 h-12 object-cover rounded"></td>
                <td class="p-3 font-medium"><?php echo $produk['nama']; ?></td>
                <td class="p-3 text-gray-600 dark:text-gray-400"><?php echo $produk['kategori']; ?></td>
                <td class="p-3"><?php echo formatRupiah($produk['harga']); ?></td>
                <td class="p-3">
                  <span class="inline-block <?php echo warnaBadgeStok($status); ?> text-xs font-semibold px-2 py-1 rounded-full"><?php echo $status; ?></span>
                </td>
                <td class="p-3">
                  <div class="flex gap-2">
                    <a href="edit-produk.php?id=<?php echo $produk['id']; ?>" class="text-blue-600 dark:text-blue-400 hover:underline text-sm font-medium">Edit</a>
                    <span class="text-gray-300 dark:text-gray-600">|</span>
                    <a href="hapus-produk.php?id=<?php echo $produk['id']; ?>" class="btn-hapus text-red-600 dark:text-red-400 hover:underline text-sm font-medium">Hapus</a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

<?php require_once "includes/footer.php"; ?>
