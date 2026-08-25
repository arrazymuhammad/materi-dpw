// Blog Pribadi — Ahmad Fauzi — assets/js/blog.js — Minggu 10 (Render Dinamis & Search)

console.log("Blog pribadi siap!");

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

// ===== KOMPONEN: DARK MODE TOGGLE =====
const btnDarkMode = document.querySelector("#btn-dark-mode");
if (btnDarkMode) {
  btnDarkMode.addEventListener("click", function () {
    document.documentElement.classList.toggle("dark");
    const modeGelapAktif = document.documentElement.classList.contains("dark");
    btnDarkMode.textContent = modeGelapAktif ? "☀️" : "🌙";
  });
}

// ===== KOMPONEN: NAV LOGGER =====
document.querySelectorAll("nav a").forEach(function (link) {
  link.addEventListener("click", function () {
    console.log(`Kamu mengklik link: ${link.textContent}`);
  });
});

// ===== KOMPONEN: ACCORDION EKSKLUSIF =====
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

// ===== HOBI DINAMIS: DATA, RENDER, SEARCH =====
let dataHobi = [];

function renderHobi(daftarHobi) {
  const container = document.querySelector("#hobi-container");
  if (!container) return;

  container.innerHTML = "";

  if (daftarHobi.length === 0) {
    container.innerHTML = `<p class="text-gray-500 col-span-full text-center py-4">Hobi tidak ditemukan.</p>`;
    return;
  }

  daftarHobi.forEach(function (hobi) {
    container.innerHTML += `
      <article class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4 transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
        <h3 class="font-semibold mb-1">${hobi.nama}</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Kategori: ${hobi.kategori} · Level: ${hobi.level}</p>
        <p class="text-gray-700 dark:text-gray-300 m-0">${hobi.deskripsi}</p>
      </article>
    `;
  });
}

async function muatDataHobi() {
  const container = document.querySelector("#hobi-container");
  if (!container) return;

  try {
    const response = await fetch("assets/data/hobi.json");
    const data = await response.json();
    dataHobi = data;
    renderHobi(dataHobi);
  } catch (error) {
    console.error("Gagal memuat data hobi:", error);
    container.innerHTML = `<p class="col-span-full text-center py-4 text-red-500">Gagal memuat hobi.</p>`;
  }
}

muatDataHobi();

const inputSearchHobi = document.querySelector("#search-hobi");
if (inputSearchHobi) {
  inputSearchHobi.addEventListener("input", function () {
    const kataKunci = inputSearchHobi.value.toLowerCase();
    const hasil = dataHobi.filter(function (hobi) {
      return hobi.nama.toLowerCase().includes(kataKunci);
    });
    renderHobi(hasil);
  });
}
