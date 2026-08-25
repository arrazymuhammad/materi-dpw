📍 **Bagian 9 dari 11** — Minggu 7: JavaScript Fundamentals, DOM Manipulation & Komponen Interaktif Dasar
[← Bagian 8](view.html?file=materi/week-07/materi-8.md) | [Daftar Isi](view.html?file=materi/week-07/materi.md)

---

# LANGKAH 9 — EVENT LISTENER (30 menit)

## Apa itu Event

**Event** adalah "sesuatu yang terjadi" di halaman yang bisa DIDETEKSI JavaScript — klik mouse, mengetik di input, submit form, scroll halaman, dst. **Event listener** adalah cara memberi tahu JavaScript: "kalau event ini terjadi pada elemen ini, jalankan kode ini."

## `addEventListener()`: Struktur Dasar

```js
const tombol = document.querySelector(".tombol-beli");

tombol.addEventListener("click", function() {
  console.log("Tombol diklik!");
});
```

📤 **Output di Console** (SETIAP kali tombol diklik): `Tombol diklik!`

Struktur: `elemen.addEventListener("nama-event", function() { ...kode yang dijalankan... });`

## Event yang Paling Sering Dipakai

| Event | Terjadi Saat |
|-------|----------------|
| `click` | Elemen diklik |
| `submit` | Form disubmit (WAJIB dipakai bersama `event.preventDefault()`, lihat di bawah) |
| `input` | Nilai input berubah SAAT DIKETIK (real-time) |
| `change` | Nilai input berubah SETELAH pengguna selesai (misal pindah fokus dari field) |
| `mouseover` / `mouseout` | Kursor masuk/keluar dari elemen |
| `keydown` | Tombol keyboard ditekan |

## Menggabungkan dengan DOM Manipulation (Bagian 8): Contoh Konkret

```js
const tombolTampilkan = document.querySelector(".tombol-detail");
const deskripsi = document.querySelector(".deskripsi-lengkap");

tombolTampilkan.addEventListener("click", function() {
  deskripsi.classList.toggle("hidden"); // asumsikan class "hidden" = display:none di CSS/Tailwind
});
```

Ini pola LENGKAP yang menyatukan SEMUA yang dipelajari minggu ini: **pilih elemen** (Bagian 7) → **dengarkan event** (Bagian 9) → **manipulasi DOM** (Bagian 8) saat event terjadi. Pola ini adalah FONDASI dari SEMUA komponen interaktif yang akan kita bangun di Bagian 10 (modal, accordion) dan seterusnya sepanjang semester.

## `event.preventDefault()`: Mencegah Perilaku Default Browser

```js
const form = document.querySelector("form");

form.addEventListener("submit", function(event) {
  event.preventDefault(); // MENCEGAH form reload halaman (perilaku default submit)
  console.log("Form akan diproses tanpa reload halaman!");
});
```

Ingat dari **W02 Bagian 7-8** — form yang di-submit SECARA DEFAULT akan me-reload halaman (mengirim request ke `action`). `event.preventDefault()` MENCEGAH ini terjadi, memberi kalian kontrol penuh untuk memproses form lewat JavaScript tanpa reload — fondasi penting untuk form yang benar-benar interaktif nanti.

⚠️ **Perhatikan parameter `event`** di dalam function — ini objek yang otomatis disediakan browser, berisi info tentang event yang terjadi (elemen mana yang memicu, dst). Kalian akan sering menulis `function(event) {...}` atau disingkat `function(e) {...}`.

## Melewatkan Function Bernama (Bukan Cuma Anonim)

Sejauh ini kita menulis function LANGSUNG di dalam `addEventListener` (disebut **anonymous function**, function tanpa nama). Kalian juga bisa memisahkannya jadi function bernama (lebih rapi kalau logikanya panjang):

```js
function tampilDeskripsi() {
  const deskripsi = document.querySelector(".deskripsi-lengkap");
  deskripsi.classList.toggle("hidden");
}

const tombol = document.querySelector(".tombol-detail");
tombol.addEventListener("click", tampilDeskripsi); // PERHATIKAN: TANPA tanda kurung () di sini!
```

⚠️ **Kesalahan sangat umum:** menulis `tombol.addEventListener("click", tampilDeskripsi())` (DENGAN kurung) — ini SALAH, karena itu berarti "panggil `tampilDeskripsi` SEKARANG JUGA dan pakai HASILNYA sebagai listener" (biasanya bukan yang diinginkan). Yang benar: sebutkan NAMA function-nya SAJA (tanpa kurung), biar `addEventListener` yang memanggilnya NANTI saat event terjadi.

## Latihan Cepat (Project Personal)

**Coba sekarang** di `assets/js/blog.js`:
```js
const tombolNav = document.querySelectorAll("nav a");

tombolNav.forEach(function(link) {
  link.addEventListener("click", function() {
    console.log(`Kamu mengklik link: ${link.textContent}`);
  });
});
```
Buka `blog-pribadi.html`, klik link nav, perhatikan Console mencatat tiap klik.

## Terapkan ke Project Kamu

**Coba sekarang** di `assets/js/main.js`, tambahkan event listener ke form Kontak kalian (mencegah reload sementara, karena belum ada PHP untuk memprosesnya):
```js
const formKontak = document.querySelector("form");

if (formKontak) {
  formKontak.addEventListener("submit", function(event) {
    event.preventDefault();
    console.log("Form berhasil dicegah dari reload. Nanti diproses PHP mulai W11.");
  });
}
```
Uji dengan submit form Kontak kalian — pastikan halaman TIDAK reload, dan pesan muncul di Console.

### 🧩 Cek Pemahaman

**1. Struktur dasar `addEventListener` adalah...**
- a) `addEventListener(function, "event")`
- b) `elemen.addEventListener("nama-event", function() {...})`
- c) `event.addEventListener(elemen)`
- d) `document.addEventListener(elemen, event)`

**2. Kenapa `tombol.addEventListener("click", namaFunction())` (DENGAN kurung) biasanya SALAH?**
- a) Sintaksnya memang benar
- b) Itu memanggil function SEKARANG JUGA (bukan menunggu event terjadi), bukan mendaftarkannya sebagai listener
- c) `addEventListener` tidak menerima function
- d) Harus selalu pakai anonymous function

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — dipanggil pada elemen target, parameter pertama nama event (string), parameter kedua function yang dijalankan saat event terjadi.
2. **b)** — menulis `namaFunction()` DENGAN kurung langsung MENGEKSEKUSI function itu saat baris kode dibaca, bukan menunggu event; yang benar cukup `namaFunction` (tanpa kurung) sebagai REFERENSI function untuk dipanggil NANTI oleh `addEventListener`.

</details>

> 🎯 **Milestone 9:** Kalian bisa membuat halaman merespons klik dan submit form tanpa reload — fondasi lengkap untuk membangun komponen interaktif sungguhan di bagian berikutnya.

---

## ➡️ Lanjut ke Bagian 10

Semua bahan sudah lengkap: seleksi DOM, manipulasi, dan event listener. Sekarang saatnya menyatukan semuanya jadi komponen interaktif sungguhan — modal dan accordion.

**[Lanjut ke Bagian 10: Komponen Interaktif Dasar (Modal & Accordion) →](view.html?file=materi/week-07/materi-10.md)**

[← Kembali ke Bagian 8](view.html?file=materi/week-07/materi-8.md) | [Daftar Isi](view.html?file=materi/week-07/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 7, Bagian 9/11</i></p>
