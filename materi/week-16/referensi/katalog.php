<?php
  $judul_halaman = "Menu";
  $halaman_aktif = "katalog";
  require_once "includes/koneksi.php";
  require_once "includes/functions.php";
  require_once "includes/data-produk.php";
  require_once "includes/header.php";
?>

    <section class="mb-12">
      <h1 class="text-2xl md:text-4xl font-bold text-primary dark:text-secondary mb-4">Menu Kami</h1>
      <p class="text-gray-700 dark:text-gray-300">Semua menu kopi dan non-kopi favorit pelanggan Kedai Kopi Nusantara.</p>
    </section>

    <section>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($data_produk as $produk): ?>
          <?php $status = tentukanStatusStok($produk['stok']); ?>
          <article class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4 relative transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
            <span class="absolute top-2 left-2 inline-block <?php echo warnaBadgeStok($status); ?> text-xs font-semibold px-2 py-1 rounded-full"><?php echo $status; ?></span>
            <img src="<?php echo $produk['gambar']; ?>" alt="<?php echo $produk['nama']; ?>" data-nama="<?php echo $produk['nama']; ?>" data-harga="<?php echo formatRupiah($produk['harga']); ?>" class="produk-gambar w-full h-40 object-cover rounded-md mb-3 mt-6 cursor-pointer transition-transform hover:scale-105">
            <h3 class="font-semibold mb-1"><?php echo $produk['nama']; ?></h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Kategori: <?php echo $produk['kategori']; ?></p>
            <p class="text-gray-600 dark:text-gray-400 mb-1"><?php echo $produk['deskripsi']; ?></p>
            <p class="font-semibold text-primary dark:text-secondary mb-2"><?php echo formatRupiah($produk['harga']); ?></p>
            <a href="detail-produk.php?id=<?php echo $produk['id']; ?>" class="text-primary dark:text-secondary font-semibold hover:underline text-sm">Lihat Detail →</a>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="mt-12">
      <h2 class="text-2xl font-semibold mb-4">Ringkasan Harga</h2>
      <table class="w-full border-collapse">
        <caption class="text-left font-semibold mb-2">Daftar Harga Menu Kedai Kopi Nusantara</caption>
        <thead>
          <tr>
            <th scope="col" class="bg-primary text-white text-left p-2">Menu</th>
            <th scope="col" class="bg-primary text-white text-left p-2">Kategori</th>
            <th scope="col" class="bg-primary text-white text-left p-2">Harga</th>
            <th scope="col" class="bg-primary text-white text-left p-2">Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($data_produk as $produk): ?>
            <tr>
              <th scope="row" class="text-left p-2 border-b border-gray-200 dark:border-gray-700"><?php echo $produk['nama']; ?></th>
              <td class="p-2 border-b border-gray-200 dark:border-gray-700"><?php echo $produk['kategori']; ?></td>
              <td class="p-2 border-b border-gray-200 dark:border-gray-700"><?php echo formatRupiah($produk['harga']); ?></td>
              <td class="p-2 border-b border-gray-200 dark:border-gray-700"><?php echo tentukanStatusStok($produk['stok']); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </section>

<?php require_once "includes/footer.php"; ?>
