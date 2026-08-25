  </main>

  <footer class="bg-primary dark:bg-gray-800 text-white pt-12 pb-6 px-4">
    <div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
      <div>
        <h3 class="font-semibold mb-3">Kedai Kopi Nusantara</h3>
        <p class="text-sm opacity-80 m-0">Kopi asli Nusantara dengan racikan modern, sejak 2020.</p>
      </div>
      <div>
        <h3 class="font-semibold mb-3">Navigasi</h3>
        <ul class="list-none p-0 space-y-2 text-sm opacity-80">
          <li><a href="index.php" class="hover:underline">Beranda</a></li>
          <li><a href="katalog.php" class="hover:underline">Menu</a></li>
          <li><a href="tentang.php" class="hover:underline">Tentang</a></li>
          <li><a href="kontak.php" class="hover:underline">Kontak</a></li>
        </ul>
      </div>
      <div>
        <h3 class="font-semibold mb-3">Kontak</h3>
        <address class="not-italic text-sm opacity-80">
          <p class="m-0">Jl. Merdeka No. 10, Ketapang</p>
          <p class="m-0"><a href="tel:081234567890" class="hover:underline">0812-3456-7890</a></p>
          <p class="m-0"><a href="mailto:halo@kedaikopinusantara.id" class="hover:underline">halo@kedaikopinusantara.id</a></p>
        </address>
      </div>
    </div>
    <div class="max-w-4xl mx-auto border-t border-white/20 pt-6 text-center text-sm opacity-70">
      <p class="m-0">&copy; <?php echo date("Y"); ?> Kedai Kopi Nusantara. Semua hak dilindungi.</p>
    </div>
  </footer>

  <div id="modal-galeri" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full p-6 relative">
      <button id="btn-tutup-modal" aria-label="Tutup" class="absolute top-3 right-3 text-gray-400 hover:text-gray-700 dark:hover:text-white text-2xl leading-none">&times;</button>
      <img id="modal-gambar" src="" alt="" class="w-full rounded-lg mb-4">
      <h2 id="modal-nama" class="text-xl font-bold mb-1"></h2>
      <p id="modal-harga" class="text-lg text-primary dark:text-secondary"></p>
    </div>
  </div>

  <script src="assets/js/main.js"></script>
</body>
</html>
