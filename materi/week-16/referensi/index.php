<?php
  $judul_halaman = "Beranda";
  $halaman_aktif = "beranda";
  require_once "includes/koneksi.php";
  require_once "includes/functions.php";
  require_once "includes/data-produk.php";
  require_once "includes/header.php";
?>

    <section class="mb-12">
      <h1 class="text-2xl md:text-4xl lg:text-5xl font-bold text-primary dark:text-secondary mb-4">Selamat Datang di Kedai Kopi Nusantara</h1>
      <p class="text-gray-700 dark:text-gray-300 mb-2">Kedai Kopi Nusantara menyajikan kopi asli Nusantara dengan racikan modern sejak tahun 2020, berlokasi di jantung kota Ketapang.</p>
      <p class="text-gray-700 dark:text-gray-300">Kami percaya secangkir kopi yang baik dimulai dari biji kopi pilihan dan tangan barista yang terlatih.</p>
    </section>

    <section class="mb-12">
      <h2 class="text-2xl font-semibold mb-4">Kenapa Memilih Kami</h2>
      <ul class="list-disc pl-6 text-gray-700 dark:text-gray-300 space-y-1">
        <li>Biji kopi lokal pilihan dari petani Nusantara</li>
        <li>Barista bersertifikat dengan racikan konsisten</li>
        <li>Suasana nyaman untuk kerja maupun bersantai</li>
      </ul>
    </section>

    <section class="mb-12">
      <h2 class="text-2xl font-semibold mb-4">Produk Unggulan</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php
          $tampil = 0;
          foreach ($data_produk as $produk):
            if ($tampil >= 3) break; // cukup tampilkan 3 produk unggulan saja
            $tampil++;
        ?>
          <article class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4 transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
            <img src="<?php echo $produk['gambar']; ?>" alt="<?php echo $produk['nama']; ?>" data-nama="<?php echo $produk['nama']; ?>" data-harga="<?php echo formatRupiah($produk['harga']); ?>" class="produk-gambar w-full h-40 object-cover rounded-md mb-3 cursor-pointer transition-transform hover:scale-105">
            <h3 class="font-semibold mb-1"><?php echo $produk['nama']; ?></h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Kategori: <?php echo $produk['kategori']; ?></p>
            <p class="text-gray-700 dark:text-gray-300 mb-2"><?php echo $produk['deskripsi']; ?>. <?php echo formatRupiah($produk['harga']); ?></p>
            <a href="detail-produk.php?id=<?php echo $produk['id']; ?>" class="text-primary dark:text-secondary font-semibold hover:underline text-sm">Lihat Detail →</a>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <aside class="mb-12 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4">
      <h2 class="text-lg font-semibold mb-2">Promo Minggu Ini</h2>
      <p class="text-gray-700 dark:text-gray-300 m-0">Beli 2 gratis 1 untuk semua menu kopi susu, khusus hari Senin.</p>
    </aside>

    <section class="mb-12">
      <h2 class="text-2xl font-semibold mb-4">Kata Pelanggan Kami</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
          <div class="text-secondary text-lg mb-2" aria-label="Rating 5 dari 5 bintang">★★★★★</div>
          <blockquote class="text-gray-700 dark:text-gray-300 mb-4 italic">"Kopi susu gula arennya juara! Selalu jadi andalan tiap pagi sebelum kerja."</blockquote>
          <p class="font-semibold m-0">Budi Santoso</p>
          <p class="text-sm text-gray-500 dark:text-gray-400 m-0">Pelanggan Setia</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
          <div class="text-secondary text-lg mb-2" aria-label="Rating 5 dari 5 bintang">★★★★★</div>
          <blockquote class="text-gray-700 dark:text-gray-300 mb-4 italic">"Suasananya nyaman buat kerja remote, wifi kencang, dan baristanya ramah-ramah."</blockquote>
          <p class="font-semibold m-0">Siti Rahayu</p>
          <p class="text-sm text-gray-500 dark:text-gray-400 m-0">Pekerja Lepas</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
          <div class="text-secondary text-lg mb-2" aria-label="Rating 4 dari 5 bintang">★★★★☆</div>
          <blockquote class="text-gray-700 dark:text-gray-300 mb-4 italic">"Harga terjangkau untuk kualitas sekelas ini. Roti bakarnya juga enak!"</blockquote>
          <p class="font-semibold m-0">Andi Wijaya</p>
          <p class="text-sm text-gray-500 dark:text-gray-400 m-0">Mahasiswa</p>
        </div>
      </div>
    </section>

    <section class="mb-12">
      <h2 class="text-2xl font-semibold mb-4">Jam Operasional</h2>
      <table class="w-full border-collapse">
        <caption class="text-left font-semibold mb-2">Jam Buka Kedai Kopi Nusantara</caption>
        <thead>
          <tr>
            <th scope="col" class="bg-primary text-white text-left p-2">Hari</th>
            <th scope="col" class="bg-primary text-white text-left p-2">Jam Buka</th>
            <th scope="col" class="bg-primary text-white text-left p-2">Jam Tutup</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <th scope="row" class="text-left p-2 border-b border-gray-200 dark:border-gray-700">Senin - Jumat</th>
            <td class="p-2 border-b border-gray-200 dark:border-gray-700">08.00</td>
            <td class="p-2 border-b border-gray-200 dark:border-gray-700">21.00</td>
          </tr>
          <tr>
            <th scope="row" class="text-left p-2 border-b border-gray-200 dark:border-gray-700">Sabtu - Minggu</th>
            <td class="p-2 border-b border-gray-200 dark:border-gray-700">09.00</td>
            <td class="p-2 border-b border-gray-200 dark:border-gray-700">22.00</td>
          </tr>
        </tbody>
      </table>
    </section>

    <section class="bg-primary dark:bg-gray-800 text-white text-center py-12 px-4 rounded-lg">
      <h2 class="text-2xl md:text-3xl font-bold mb-3">Siap Menikmati Kopi Terbaik di Ketapang?</h2>
      <p class="mb-6 opacity-90">Kunjungi kedai kami hari ini atau hubungi untuk pemesanan grup.</p>
      <div class="flex flex-col md:flex-row gap-4 justify-center">
        <a href="katalog.php" class="bg-white text-primary px-6 py-3 rounded-lg font-semibold transition-colors duration-200 hover:bg-gray-100">Lihat Menu</a>
        <a href="kontak.php" class="bg-secondary text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-200 hover:opacity-90">Hubungi Kami</a>
      </div>
    </section>

<?php require_once "includes/footer.php"; ?>
