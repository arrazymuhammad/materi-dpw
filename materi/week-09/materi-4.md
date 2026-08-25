📍 **Bagian 4 dari 11** — Minggu 9: JavaScript Lanjutan: Komponen Interaktif & Integrasi Proyek
[← Bagian 3](view.html?file=materi/week-09/materi-3.md) | [Daftar Isi](view.html?file=materi/week-09/materi.md)

---

# LANGKAH 4 — ACCORDION EKSKLUSIF (30 menit)

## Recap Accordion dari W07

Ingat accordion FAQ dari **W07 Bagian 10** — SETIAP item independen, bisa dibuka bersamaan tanpa saling memengaruhi. Untuk FAQ pendek (2-3 pertanyaan), ini sudah cukup. Tapi untuk FAQ PANJANG (5+ pertanyaan), membiarkan SEMUA terbuka sekaligus membuat halaman jadi sangat panjang dan berantakan — di sinilah **accordion eksklusif** (cuma satu terbuka sekaligus) jadi pilihan lebih baik.

## HTML: Sama Persis Seperti W07

```html
<div class="accordion-eksklusif">
  <div class="border rounded-lg overflow-hidden mb-2">
    <button class="accordion-toggle w-full text-left p-4 bg-gray-100 dark:bg-gray-700 font-semibold flex justify-between items-center">
      Apakah kopi bisa dibungkus untuk dibawa pulang?
      <span class="accordion-icon">▼</span>
    </button>
    <div class="accordion-content hidden p-4 text-gray-600 dark:text-gray-400">
      Tentu bisa! Kami menyediakan kemasan take-away untuk semua menu.
    </div>
  </div>
  <!-- ulangi untuk item FAQ lain -->
</div>
```

## JavaScript: Menutup Item Lain Sebelum Membuka yang Baru

```js
const accordionContainer = document.querySelector(".accordion-eksklusif");
const accordionToggles = accordionContainer.querySelectorAll(".accordion-toggle");

accordionToggles.forEach(function (toggle) {
  toggle.addEventListener("click", function () {
    const content = toggle.nextElementSibling;
    const sedangTerbuka = !content.classList.contains("hidden");

    // 1. Tutup SEMUA item dulu (pola "reset semua" dari Bagian 3)
    accordionToggles.forEach(function (t) {
      t.nextElementSibling.classList.add("hidden");
      t.querySelector(".accordion-icon").textContent = "▼";
    });

    // 2. Kalau item yang diklik TADINYA tertutup, buka dia (kalau tadinya SUDAH terbuka, biarkan tertutup — efek toggle)
    if (!sedangTerbuka) {
      content.classList.remove("hidden");
      toggle.querySelector(".accordion-icon").textContent = "▲";
    }
  });
});
```

Perhatikan variabel `sedangTerbuka` DISIMPAN sebelum langkah "tutup semua" dijalankan — kalau kalian cek KONDISINYA SETELAH menutup semua, hasilnya akan selalu `false` (karena sudah keburu ditutup!). Ini kesalahan urutan logika yang sering dialami pemula — biasakan CATAT kondisi PENTING sebelum mengubahnya.

⚠️ **Kesalahan umum:** lupa `accordionContainer.querySelectorAll` (di-scope ke SATU accordion) dan malah pakai `document.querySelectorAll(".accordion-toggle")` (SEMUA accordion di halaman) — kalau halaman punya LEBIH dari satu grup accordion eksklusif terpisah, ini akan membuat SEMUA grup saling memengaruhi (padahal harusnya independen per grup). Untuk semester ini, cukup pahami konsepnya lewat SATU grup accordion.

## Latihan Cepat (Project Personal)

**Coba sekarang**, ubah 2 accordion FAQ dari `blog-pribadi.html` (Bagian dari W07) supaya jadi eksklusif dengan pola di atas.

## Terapkan ke Project Kamu

**Coba sekarang**, ubah FAQ accordion di `detail-produk.html` project UMKM kalian jadi eksklusif — tambahkan minimal 2 pertanyaan FAQ lagi (total 5+) supaya efek "hanya satu terbuka" benar-benar terasa manfaatnya.

### 🧩 Cek Pemahaman

**1. Kenapa variabel `sedangTerbuka` harus disimpan SEBELUM langkah "tutup semua item" dijalankan?**
- a) Supaya kode lebih pendek
- b) Kalau dicek SETELAH ditutup, hasilnya akan selalu false karena kondisinya sudah keburu berubah
- c) Tidak ada alasan khusus, bisa ditaruh di mana saja
- d) JavaScript mewajibkan urutan itu

**2. Apa risiko memakai `document.querySelectorAll(".accordion-toggle")` (bukan di-scope ke satu container) kalau halaman punya BEBERAPA grup accordion eksklusif terpisah?**
- a) Tidak ada risiko
- b) Semua grup accordion akan saling memengaruhi, padahal seharusnya independen satu sama lain
- c) Accordion tidak akan berfungsi sama sekali
- d) Halaman akan error

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — kalau kondisi dicek setelah langkah "tutup semua" dijalankan, nilai `sedangTerbuka` akan selalu `false` karena elemen sudah keburu ditutup di langkah sebelumnya, membuat logika toggle tidak berfungsi.
2. **b)** — tanpa di-scope ke container tertentu, `querySelectorAll` mengambil SEMUA elemen dengan class itu di seluruh halaman, membuat grup accordion yang seharusnya terpisah malah saling menutup satu sama lain.

</details>

> 🎯 **Milestone 4:** FAQ accordion di project UMKM kalian sekarang eksklusif — membuka satu pertanyaan otomatis menutup yang lain, halaman terasa lebih rapi dengan FAQ yang lebih banyak.

---

## ➡️ Lanjut ke Bagian 5

Sekarang kita bangun komponen yang akan sangat terasa manfaatnya di HP: menu navigasi mobile yang bisa dibuka-tutup.

**[Lanjut ke Bagian 5: Dropdown & Menu Mobile →](view.html?file=materi/week-09/materi-5.md)**

[← Kembali ke Bagian 3](view.html?file=materi/week-09/materi-3.md) | [Daftar Isi](view.html?file=materi/week-09/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 9, Bagian 4/11</i></p>
