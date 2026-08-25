// Kedai Kopi Nusantara — main.js — Minggu 10 (Render Dinamis, Search/Filter/Sort, Fetch API)

console.log("main.js dimuat");

// ===== HELPER REUSABLE =====
function toggleDenganIkon(selectorTombol, selectorTarget, ikonBuka, ikonTutup) {
  const tombol = document.querySelector(selectorTombol);
  const target = document.querySelector(selectorTarget);
  if (!tombol || !target) return;

  tombol.addEventListener("click", function () {
    target.classList.toggle("hidden");
    const sedangTerbuka = !target.classList.contains("hidden");
    if (tombol.hasAttribute("aria-expanded")) {
      tombol.setAttribute("aria-expanded", sedangTerbuka);
    }
    tombol.textContent = sedangTerbuka ? ikonTutup : ikonBuka;
  });
}

// ===== KOMPONEN: MENU MOBILE =====
toggleDenganIkon("#btn-menu-mobile", "#nav-menu", "☰", "✕");

const navMenu = document.querySelector("#nav-menu");
if (navMenu) {
  navMenu.querySelectorAll("a").forEach(function (link) {
    link.addEventListener("click", function () {
      navMenu.classList.add("hidden");
      const btnMenu = document.querySelector("#btn-menu-mobile");
      if (btnMenu) {
        btnMenu.setAttribute("aria-expanded", "false");
        btnMenu.textContent = "☰";
      }
    });
  });
}

// ===== KOMPONEN: DARK MODE TOGGLE =====
const btnDarkMode = document.querySelector("#btn-dark-mode");
if (btnDarkMode) {
  btnDarkMode.addEventListener("click", function () {
    document.documentElement.classList.toggle("dark");
    const modeGelapAktif = document.documentElement.classList.contains("dark");
    btnDarkMode.textContent = modeGelapAktif ? "☀️" : "🌙";
  });
}

// ===== KOMPONEN: MODAL KONFIRMASI HAPUS (admin/produk.html, dari W07) =====
document.querySelectorAll(".btn-hapus").forEach(function (tombol) {
  tombol.addEventListener("click", function (event) {
    event.preventDefault();
    const yakin = confirm("Yakin ingin menghapus produk ini?");
    if (yakin) {
      console.log("Produk akan dihapus (logika sungguhan menyusul di W14).");
    } else {
      console.log("Penghapusan dibatalkan.");
    }
  });
});

// ===== KOMPONEN: ACCORDION EKSKLUSIF (FAQ, detail-produk.html) =====
const accordionContainer = document.querySelector(".accordion-eksklusif");
if (accordionContainer) {
  const accordionToggles = accordionContainer.querySelectorAll(".accordion-toggle");

  accordionToggles.forEach(function (toggle) {
    toggle.addEventListener("click", function () {
      const content = toggle.nextElementSibling;
      const sedangTerbuka = !content.classList.contains("hidden");

      accordionToggles.forEach(function (t) {
        t.nextElementSibling.classList.add("hidden");
        t.querySelector(".accordion-icon").textContent = "▼";
      });

      if (!sedangTerbuka) {
        content.classList.remove("hidden");
        toggle.querySelector(".accordion-icon").textContent = "▲";
      }
    });
  });
}

// ===== KOMPONEN: TAB (detail-produk.html) =====
const tabButtons = document.querySelectorAll(".tab-btn");
const tabContents = document.querySelectorAll(".tab-content");

if (tabButtons.length > 0) {
  tabButtons.forEach(function (button) {
    button.addEventListener("click", function () {
      tabContents.forEach(function (content) {
        content.classList.add("hidden");
      });
      tabButtons.forEach(function (btn) {
        btn.classList.remove("active", "border-primary", "text-primary");
        btn.classList.add("text-gray-500");
      });

      const targetId = "tab-" + button.dataset.tab;
      const target = document.querySelector("#" + targetId);
      if (target) target.classList.remove("hidden");

      button.classList.add("active", "border-primary", "text-primary");
      button.classList.remove("text-gray-500");
    });
  });
}

// ===== KATALOG DINAMIS: DATA, RENDER, SEARCH, FILTER, SORT (katalog.html) =====
let dataProduk = []; // diisi lewat fetch(), lihat muatDataProduk() di bawah

function renderProduk(daftarProduk) {
  const container = document.querySelector("#katalog-container");
  if (!container) return;

  container.innerHTML = "";

  if (daftarProduk.length === 0) {
    container.innerHTML = `<p class="text-gray-500 col-span-full text-center py-8">Produk tidak ditemukan.</p>`;
    return;
  }

  daftarProduk.forEach(function (produk) {
    const kartuHTML = `
      <article class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4 transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
        <img src="${produk.gambar}" alt="${produk.nama}" data-nama="${produk.nama}" data-harga="Rp ${produk.harga.toLocaleString("id-ID")}" class="produk-gambar w-full h-40 object-cover rounded-md mb-3 cursor-pointer transition-transform hover:scale-105">
        <h3 class="font-semibold mb-1">${produk.nama}</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Kategori: ${produk.kategori}</p>
        <p class="text-gray-700 dark:text-gray-300">${produk.deskripsi}</p>
        <p class="font-semibold text-primary dark:text-secondary mt-2">Rp ${produk.harga.toLocaleString("id-ID")}</p>
      </article>
    `;
    container.innerHTML += kartuHTML;
  });

  pasangEventModalGaleri(); // pasang ulang listener modal, karena gambar baru saja dibuat ulang
}

async function muatDataProduk() {
  const container = document.querySelector("#katalog-container");
  if (!container) return; // halaman ini tidak punya katalog, tidak perlu fetch

  container.innerHTML = `<p class="col-span-full text-center py-8">Memuat produk...</p>`;

  try {
    const response = await fetch("assets/data/produk.json");
    const data = await response.json();
    dataProduk = data;
    renderProduk(dataProduk);
  } catch (error) {
    console.error("Gagal memuat data produk:", error);
    container.innerHTML = `<p class="col-span-full text-center py-8 text-red-500">Gagal memuat produk.</p>`;
  }
}

muatDataProduk();

// --- Search ---
const inputSearch = document.querySelector("#search-produk");
if (inputSearch) {
  inputSearch.addEventListener("input", function () {
    const kataKunci = inputSearch.value.toLowerCase();
    const hasilPencarian = dataProduk.filter(function (produk) {
      return produk.nama.toLowerCase().includes(kataKunci);
    });
    renderProduk(hasilPencarian);
  });
}

// --- Filter Kategori ---
const filterButtons = document.querySelectorAll(".filter-btn");
if (filterButtons.length > 0) {
  filterButtons.forEach(function (tombol) {
    tombol.addEventListener("click", function () {
      filterButtons.forEach(function (btn) {
        btn.classList.remove("active", "bg-primary", "text-white");
        btn.classList.add("bg-gray-200", "dark:bg-gray-700");
      });
      tombol.classList.add("active", "bg-primary", "text-white");
      tombol.classList.remove("bg-gray-200", "dark:bg-gray-700");

      const kategoriDipilih = tombol.dataset.kategori;

      if (kategoriDipilih === "semua") {
        renderProduk(dataProduk);
      } else {
        const hasilFilter = dataProduk.filter(function (produk) {
          return produk.kategori === kategoriDipilih;
        });
        renderProduk(hasilFilter);
      }
    });
  });
}

// --- Sort Harga ---
const inputSort = document.querySelector("#sort-harga");
if (inputSort) {
  inputSort.addEventListener("change", function () {
    const opsiSort = inputSort.value;
    let dataTerurut = [...dataProduk];

    if (opsiSort === "termurah") {
      dataTerurut.sort(function (a, b) { return a.harga - b.harga; });
    } else if (opsiSort === "termahal") {
      dataTerurut.sort(function (a, b) { return b.harga - a.harga; });
    }

    renderProduk(dataTerurut);
  });
}

// ===== KOMPONEN: MODAL GALERI PRODUK (katalog.html, dipasang ulang tiap render) =====
function pasangEventModalGaleri() {
  const semuaGambarProduk = document.querySelectorAll(".produk-gambar");
  const modalGaleri = document.querySelector("#modal-galeri");
  if (semuaGambarProduk.length === 0 || !modalGaleri) return;

  const modalGambar = document.querySelector("#modal-gambar");
  const modalNama = document.querySelector("#modal-nama");
  const modalHarga = document.querySelector("#modal-harga");

  semuaGambarProduk.forEach(function (gambar) {
    gambar.addEventListener("click", function () {
      modalGambar.src = gambar.src;
      modalGambar.alt = gambar.alt;
      modalNama.textContent = gambar.dataset.nama;
      modalHarga.textContent = gambar.dataset.harga;
      modalGaleri.classList.remove("hidden");
    });
  });
}

const modalGaleriEl = document.querySelector("#modal-galeri");
if (modalGaleriEl) {
  const btnTutupModal = document.querySelector("#btn-tutup-modal");
  if (btnTutupModal) {
    btnTutupModal.addEventListener("click", function () {
      modalGaleriEl.classList.add("hidden");
    });
  }

  modalGaleriEl.addEventListener("click", function (event) {
    if (event.target === modalGaleriEl) {
      modalGaleriEl.classList.add("hidden");
    }
  });

  document.addEventListener("keydown", function (event) {
    if (event.key === "Escape" && !modalGaleriEl.classList.contains("hidden")) {
      modalGaleriEl.classList.add("hidden");
    }
  });
}

// ===== FORM KONTAK: cegah reload (belum ada backend, PHP menyusul W11) =====
const formKontak = document.querySelector("form");
if (formKontak) {
  formKontak.addEventListener("submit", function (event) {
    event.preventDefault();
    console.log("Form berhasil dicegah dari reload. Diproses PHP mulai W11.");
  });
}
