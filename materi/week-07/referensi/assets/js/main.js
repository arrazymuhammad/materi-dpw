// Kedai Kopi Nusantara — main.js — Minggu 7 (JavaScript Fundamentals & Komponen Interaktif)

console.log("Kedai Kopi Nusantara — main.js dimuat.");

// ===== Konfirmasi Hapus (halaman admin/produk.html) =====
const tombolHapus = document.querySelectorAll(".btn-hapus");

tombolHapus.forEach(function (tombol) {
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

// ===== Accordion FAQ (halaman publik) =====
const accordionToggles = document.querySelectorAll(".accordion-toggle");

accordionToggles.forEach(function (toggle) {
  toggle.addEventListener("click", function () {
    const content = toggle.nextElementSibling;
    content.classList.toggle("hidden");

    const icon = toggle.querySelector(".accordion-icon");
    icon.textContent = content.classList.contains("hidden") ? "▼" : "▲";
  });
});

// ===== Cegah reload form Kontak (belum ada backend, PHP menyusul W11) =====
const formKontak = document.querySelector("form");

if (formKontak) {
  formKontak.addEventListener("submit", function (event) {
    event.preventDefault();
    console.log("Form berhasil dicegah dari reload. Diproses PHP mulai W11.");
  });
}
