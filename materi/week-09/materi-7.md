📍 **Bagian 7 dari 11** — Minggu 9: JavaScript Lanjutan: Komponen Interaktif & Integrasi Proyek
[← Bagian 6](view.html?file=materi/week-09/materi-6.md) | [Daftar Isi](view.html?file=materi/week-09/materi.md)

---

# LANGKAH 7 — REFACTOR JS JADI REUSABLE (30 menit)

## Apa itu "Refactoring"

**Refactoring** = mengubah STRUKTUR kode TANPA mengubah HASIL AKHIRNYA (perilaku halaman tetap sama persis, kode di baliknya jadi lebih rapi). Kita sudah singgung istilah ini sekilas di **W03 Bagian 10**. Sekarang kita PRAKTIKKAN sungguhan.

## Masalah: Kode yang Berulang

Bandingkan modal (Bagian 2), tab (Bagian 3), dan accordion (Bagian 4) — perhatikan POLANYA MIRIP: pilih elemen, `addEventListener`, `classList.toggle`/`add`/`remove`. Kalau kalian punya BANYAK modal/dropdown di halaman berbeda, menulis kode HAMPIR SAMA berkali-kali itu membuang waktu dan RENTAN BUG (lupa update satu tempat saat memperbaiki sesuatu).

## Membuat Function Reusable untuk Toggle Visibility

```js
// Function yang bisa dipakai untuk ELEMEN APAPUN yang butuh show/hide
function toggleElemen(selector) {
  const elemen = document.querySelector(selector);
  if (elemen) {
    elemen.classList.toggle("hidden");
  }
}

// Sekarang dipakai ULANG untuk BANYAK komponen berbeda:
document.querySelector("#btn-buka-modal").addEventListener("click", function () {
  toggleElemen("#modal-galeri");
});

document.querySelector("#btn-menu-mobile").addEventListener("click", function () {
  toggleElemen("#nav-menu");
});
```

Perhatikan: SATU function `toggleElemen` sekarang dipakai untuk DUA komponen berbeda (modal DAN menu mobile) — kalau nanti ada bug di logika toggle, kalian CUKUP perbaiki di SATU tempat (di dalam function), bukan mencari-cari di banyak tempat kode yang mirip.

## Function dengan Parameter Lebih Lengkap: Toggle dengan Update Ikon

```js
function toggleDenganIkon(selectorTombol, selectorTarget, ikonBuka, ikonTutup) {
  const tombol = document.querySelector(selectorTombol);
  const target = document.querySelector(selectorTarget);

  tombol.addEventListener("click", function () {
    target.classList.toggle("hidden");
    const sedangTerbuka = !target.classList.contains("hidden");
    tombol.textContent = sedangTerbuka ? ikonTutup : ikonBuka;
  });
}

// Dipakai untuk menu mobile:
toggleDenganIkon("#btn-menu-mobile", "#nav-menu", "☰", "✕");

// Dipakai LAGI untuk dark mode (parameter beda, function SAMA):
toggleDenganIkon("#btn-dark-mode", "html", "🌙", "☀️");
```

Ini contoh KONKRET kenapa function dengan parameter (dari **W07 Bagian 6**) begitu berguna — SATU definisi function, dipakai ULANG dengan konfigurasi BERBEDA-BEDA tiap kali dipanggil.

## Kapan REFACTOR, Kapan Tidak Perlu

⚠️ Refactoring itu PENTING, tapi jangan berlebihan. Untuk semester ini, cukup refactor kalau kalian menyadari MENULIS KODE YANG SAMA PERSIS 3 kali atau lebih — itu sinyal jelas butuh function reusable. Kalau cuma 1-2 kali, terkadang menulis langsung tetap lebih SEDERHANA dan mudah dibaca dibanding memaksakan function generik yang malah membingungkan.

## Menyusun Kode JS jadi Terorganisir

```js
// ===== KONFIGURASI DASAR =====
console.log("main.js dimuat");

// ===== KOMPONEN: MODAL =====
// ...kode modal...

// ===== KOMPONEN: TAB =====
// ...kode tab...

// ===== KOMPONEN: ACCORDION =====
// ...kode accordion...

// ===== KOMPONEN: MENU MOBILE & DARK MODE =====
// ...kode toggle...
```

Memberi KOMENTAR PEMISAH yang jelas antar bagian (seperti contoh di atas) membuat file `main.js` yang panjang tetap mudah DINAVIGASI — kebiasaan kecil yang sangat membantu kalian sendiri 3 bulan kemudian saat harus membuka lagi file ini.

## Latihan Cepat (Project Personal)

**Coba sekarang**, refactor `assets/js/blog.js` kalian — cari kode yang berulang (modal, accordion, dst dari latihan sebelumnya), buat SATU function reusable untuk polanya.

## Terapkan ke Project Kamu

**Coba sekarang**, refactor `assets/js/main.js` project UMKM kalian:
1. Buat function `toggleDenganIkon` (atau serupa) seperti contoh di atas.
2. Pakai function itu untuk menu mobile DAN dark mode toggle (gantikan kode yang sebelumnya ditulis terpisah).
3. Tambahkan komentar pemisah antar bagian kode.

### 🧩 Cek Pemahaman

**1. Apa yang dimaksud "refactoring" kode?**
- a) Menambah fitur baru
- b) Mengubah struktur kode tanpa mengubah hasil/perilaku akhirnya, membuatnya lebih rapi dan mudah di-maintain
- c) Menghapus kode yang tidak dipakai
- d) Menerjemahkan kode ke bahasa lain

**2. Kapan SEBAIKNYA membuat function reusable dibanding menulis kode langsung berulang?**
- a) Selalu, tanpa terkecuali sejak baris pertama
- b) Kalau menyadari menulis kode yang SANGAT MIRIP 3 kali atau lebih
- c) Tidak pernah, selalu tulis langsung
- d) Cuma untuk kode yang berhubungan dengan warna

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — refactoring adalah menata ulang struktur kode (misalnya menggabungkan kode berulang jadi satu function) tanpa mengubah APA yang dilakukan program dari sudut pandang pengguna.
2. **b)** — begitu pola yang sama muncul berkali-kali (aturan praktis: 3 kali atau lebih), itu sinyal kuat untuk digabungkan jadi satu function reusable, mengurangi duplikasi dan risiko bug tidak sinkron.

</details>

> 🎯 **Milestone 7:** Kode JavaScript project UMKM kalian sekarang lebih rapi — komponen serupa (modal, menu mobile, dark mode) memakai function reusable yang sama, bukan kode yang diulang-ulang.

---

## ➡️ Lanjut ke Bagian 8

Sekarang kita perluas modal galeri dari Bagian 2 supaya bisa menampilkan BANYAK gambar berbeda tergantung produk mana yang diklik.

**[Lanjut ke Bagian 8: Modal Galeri Produk →](view.html?file=materi/week-09/materi-8.md)**

[← Kembali ke Bagian 6](view.html?file=materi/week-09/materi-6.md) | [Daftar Isi](view.html?file=materi/week-09/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 9, Bagian 7/11</i></p>
