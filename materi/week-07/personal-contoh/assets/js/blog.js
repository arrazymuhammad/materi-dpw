// Blog Pribadi — Ahmad Fauzi — assets/js/blog.js — Minggu 7 (JavaScript Fundamentals)

console.log("Blog pribadi siap!");

const tombolNav = document.querySelectorAll("nav a");

tombolNav.forEach(function (link) {
  link.addEventListener("click", function () {
    console.log(`Kamu mengklik link: ${link.textContent}`);
  });
});

const accordionToggles = document.querySelectorAll(".accordion-toggle");

accordionToggles.forEach(function (toggle) {
  toggle.addEventListener("click", function () {
    const content = toggle.nextElementSibling;
    content.classList.toggle("hidden");

    const icon = toggle.querySelector(".accordion-icon");
    icon.textContent = content.classList.contains("hidden") ? "▼" : "▲";
  });
});
