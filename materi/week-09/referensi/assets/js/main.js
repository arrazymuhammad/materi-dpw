// Kedai Kopi Nusantara — main.js — Minggu 9 (Komponen Interaktif & Integrasi Proyek)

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

// ===== KOMPONEN: MODAL GALERI PRODUK (katalog.html) =====
const semuaGambarProduk = document.querySelectorAll(".produk-gambar");
const modalGaleri = document.querySelector("#modal-galeri");

if (semuaGambarProduk.length > 0 && modalGaleri) {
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

  const btnTutupModal = document.querySelector("#btn-tutup-modal");
  if (btnTutupModal) {
    btnTutupModal.addEventListener("click", function () {
      modalGaleri.classList.add("hidden");
    });
  }

  modalGaleri.addEventListener("click", function (event) {
    if (event.target === modalGaleri) {
      modalGaleri.classList.add("hidden");
    }
  });

  document.addEventListener("keydown", function (event) {
    if (event.key === "Escape" && !modalGaleri.classList.contains("hidden")) {
      modalGaleri.classList.add("hidden");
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
