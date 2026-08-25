<?php
  $judul_halaman = "Kontak";
  $halaman_aktif = "kontak";
  require_once "includes/header.php";
?>

    <nav aria-label="Breadcrumb" class="text-sm text-gray-500 dark:text-gray-400 mb-6">
      <a href="index.php" class="hover:underline">Beranda</a> / <span aria-current="page" class="text-gray-800 dark:text-gray-200 font-medium">Kontak</span>
    </nav>

    <h1 class="text-3xl font-bold text-primary dark:text-secondary mb-6">Hubungi Kami</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

      <div>
        <h2 class="text-xl font-semibold mb-4">Informasi Kontak</h2>
        <ul class="list-none p-0 space-y-3 text-gray-700 dark:text-gray-300">
          <li class="flex items-start gap-2"><span>📍</span><span>Jl. Merdeka No. 10, Ketapang, Kalimantan Barat</span></li>
          <li class="flex items-start gap-2"><span>📞</span><a href="tel:081234567890" class="hover:underline">0812-3456-7890</a></li>
          <li class="flex items-start gap-2"><span>✉️</span><a href="mailto:halo@kedaikopinusantara.id" class="hover:underline">halo@kedaikopinusantara.id</a></li>
          <li class="flex items-start gap-2"><span>🕐</span><span>Senin-Jumat 08.00-21.00, Sabtu-Minggu 09.00-22.00</span></li>
        </ul>

        <div class="mt-6 aspect-video bg-gray-200 dark:bg-gray-700 rounded-lg flex items-center justify-center text-gray-500">
          [Placeholder Peta Lokasi]
        </div>
      </div>

      <div>
        <h2 class="text-xl font-semibold mb-4">Kirim Pesan</h2>
        <form action="#" method="POST" class="flex flex-col gap-4">
          <p>
            <label for="nama" class="block font-semibold mb-1">Nama</label><br>
            <input type="text" id="nama" name="nama" required minlength="3" placeholder="contoh: Ahmad Fauzi"
              class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-800 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
          </p>

          <p>
            <label for="email" class="block font-semibold mb-1">Email</label><br>
            <input type="email" id="email" name="email" required placeholder="contoh: nama@email.com"
              class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-800 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
          </p>

          <p>
            <label for="hp" class="block font-semibold mb-1">No. HP</label><br>
            <input type="tel" id="hp" name="hp" required pattern="[0-9]{10,13}" title="Masukkan 10-13 digit angka tanpa spasi" placeholder="contoh: 081234567890"
              class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-800 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
          </p>

          <fieldset class="border border-gray-300 dark:border-gray-600 rounded-lg p-4">
            <legend class="font-semibold px-1">Topik Pesan</legend>
            <input type="radio" id="tanya" name="topik" value="tanya">
            <label for="tanya">Pertanyaan</label><br>

            <input type="radio" id="saran" name="topik" value="saran">
            <label for="saran">Saran</label><br>

            <input type="radio" id="komplain" name="topik" value="komplain">
            <label for="komplain">Komplain</label>
          </fieldset>

          <p>
            <label for="pesan" class="block font-semibold mb-1">Pesan</label><br>
            <textarea id="pesan" name="pesan" rows="4" required minlength="10"
              class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-800 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
          </p>

          <p class="flex gap-3">
            <button type="submit" class="bg-primary text-white px-4 py-2 rounded-lg transition-colors duration-200 hover:bg-secondary">Kirim Pesan</button>
            <button type="reset" class="bg-gray-200 dark:bg-gray-700 px-4 py-2 rounded-lg transition-colors duration-200 hover:bg-gray-300 dark:hover:bg-gray-600">Kosongkan</button>
          </p>
        </form>
      </div>

    </div>

<?php require_once "includes/footer.php"; ?>
