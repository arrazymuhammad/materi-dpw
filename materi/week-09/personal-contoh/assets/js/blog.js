// Blog Pribadi — Ahmad Fauzi — assets/js/blog.js — Minggu 9 (Komponen Interaktif & Integrasi)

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
