📍 **Bagian 8 dari 11** — Minggu 7: JavaScript Fundamentals, DOM Manipulation & Komponen Interaktif Dasar
[← Bagian 7](view.html?file=materi/week-07/materi-7.md) | [Daftar Isi](view.html?file=materi/week-07/materi.md)

---

# LANGKAH 8 — DOM MANIPULATION (35 menit)

## Mengubah Teks: `textContent` vs `innerHTML`

```html
<h1 id="judul">Judul Lama</h1>
```

```js
const judul = document.querySelector("#judul");

judul.textContent = "Judul Baru";        // ganti teks polos
judul.innerHTML = "Judul <em>Baru</em>"; // ganti dengan HTML sungguhan (tag em ikut dirender)
```

👁️ **Sebelum/Sesudah** (hasil setelah kode di atas dijalankan):

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<p><strong>Sebelum:</strong></p>
<h1 style="font-size:1.3rem;">Judul Lama</h1>
<p><strong>Sesudah <code>textContent</code>:</strong></p>
<h1 style="font-size:1.3rem;">Judul Baru</h1>
<p><strong>Sesudah <code>innerHTML</code>:</strong></p>
<h1 style="font-size:1.3rem;">Judul <em>Baru</em></h1>
</div>

⚠️ **Peringatan keamanan penting:** `innerHTML` menjalankan HTML APAPUN yang dimasukkan — kalau kalian tidak sengaja memasukkan teks dari INPUT PENGGUNA langsung ke `innerHTML` tanpa memfilternya, ini bisa jadi celah keamanan serius (disebut **XSS — Cross-Site Scripting**, penyerang bisa menyisipkan `<script>` jahat). **Aturan aman semester ini: pakai `textContent` sebagai DEFAULT, cuma pakai `innerHTML` kalau kalian YAKIN kontennya aman (data yang kalian tulis sendiri, bukan dari input pengguna).**

## Mengubah Style Langsung

```js
const judul = document.querySelector("#judul");

judul.style.color = "red";
judul.style.fontSize = "32px";      // perhatikan: CSS "font-size" jadi "fontSize" (camelCase!) di JavaScript
judul.style.backgroundColor = "yellow";
```

⚠️ Property CSS yang punya tanda minus (`font-size`, `background-color`) HARUS ditulis `camelCase` (`fontSize`, `backgroundColor`) saat diakses lewat JavaScript — ingat konvensi penamaan dari Bagian 2.

## Mengubah Class: Cara yang LEBIH DISUKAI daripada `style`

```js
const kartu = document.querySelector(".kartu-produk");

kartu.classList.add("aktif");       // tambah class baru
kartu.classList.remove("aktif");    // hapus class
kartu.classList.toggle("aktif");    // kalau ADA, hapus; kalau TIDAK ADA, tambahkan (SANGAT berguna!)
kartu.classList.contains("aktif");  // true/false — cek apakah class itu ada
```

**Kenapa `classList` lebih disukai dibanding `style` langsung?** Karena styling (warna, ukuran, dst) tetap didefinisikan di file CSS (`assets/css/style.css` atau Tailwind) — JavaScript CUMA menambah/menghapus NAMA CLASS, bukan menulis ulang CSS-nya. Ini menjaga pemisahan tanggung jawab yang rapi: HTML=struktur, CSS=tampilan (termasuk tampilan "aktif"/"nonaktif"), JS=LOGIKA kapan class itu ditambah/dihapus. Kita akan pakai `classList.toggle()` SANGAT SERING mulai Bagian 10 (modal, accordion).

## Mengubah Atribut

```js
const gambar = document.querySelector("img");

gambar.setAttribute("src", "produk-baru.jpg");
gambar.setAttribute("alt", "Deskripsi baru");

console.log(gambar.getAttribute("src")); // baca nilai atribut
```

## Membuat Elemen Baru dan Menambahkannya ke Halaman

```js
const daftarProduk = document.querySelector(".daftar-produk");

const produkBaru = document.createElement("article"); // buat elemen <article> baru
produkBaru.textContent = "Produk Baru";
produkBaru.classList.add("kartu-produk");

daftarProduk.appendChild(produkBaru); // TEMPELKAN elemen baru itu ke dalam .daftar-produk
```

Ini pola yang akan JAUH lebih penting mulai **W10** (render list produk dari data JSON) — untuk sekarang, cukup pahami MEKANISMENYA: `createElement` → atur isinya → `appendChild` untuk menempelkannya ke DOM.

## Latihan Cepat (Project Personal)

**Coba sekarang** di `assets/js/blog.js`, ubah teks sapaan berdasarkan jam (bonus: pakai `Date`, objek bawaan JavaScript untuk tanggal/waktu):
```js
const heading = document.querySelector("h1");
heading.textContent = "Selamat Datang di Blog Saya!";
heading.style.color = "#2c3e50";
```
Buka `blog-pribadi.html` lewat browser, refresh, perhatikan judul berubah sesuai kode JS kalian.

## Terapkan ke Project Kamu

**Coba sekarang** di `assets/js/main.js`, praktikkan DOM manipulation di `index.html` kalian:
```js
const heading = document.querySelector("h1");
heading.classList.add("text-primary"); // kalau belum ada, tambahkan (aman dipanggil walau sudah ada)

const promoBox = document.querySelector("aside");
if (promoBox) {
  promoBox.style.border = "2px solid gold";
}
```
Refresh halaman, buktikan perubahan visual benar-benar terjadi (heading dan promo box).

### 🧩 Cek Pemahaman

**1. Kenapa `textContent` lebih aman dipakai sebagai default dibanding `innerHTML`?**
- a) `textContent` lebih cepat dieksekusi
- b) `innerHTML` menjalankan HTML apapun yang dimasukkan, berisiko celah keamanan XSS kalau berisi input pengguna yang tidak difilter
- c) `textContent` mendukung lebih banyak browser
- d) Tidak ada beda keamanan

**2. Kenapa `classList.add()`/`remove()`/`toggle()` lebih disukai dibanding mengubah `style` langsung lewat JavaScript?**
- a) `classList` lebih pendek diketik
- b) Menjaga pemisahan tanggung jawab: CSS tetap mengatur tampilan, JS cuma mengatur KAPAN suatu class (dan tampilannya) aktif
- c) `style` tidak didukung browser modern
- d) `classList` bisa mengubah HTML, `style` tidak

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `innerHTML` merender HTML apapun yang dimasukkan, termasuk kode berbahaya kalau sumbernya dari input pengguna yang tidak difilter (celah XSS); `textContent` cuma memperlakukan input sebagai teks polos, jauh lebih aman.
2. **b)** — dengan `classList`, definisi visual (warna, ukuran, dst) tetap terpusat di file CSS; JavaScript cuma mengatur logika kapan tampilan itu perlu aktif/nonaktif, menjaga kode tetap terorganisir dan mudah di-maintain.

</details>

> 🎯 **Milestone 8:** Kalian bisa mengubah teks, style, class, dan bahkan membuat elemen baru lewat JavaScript, dengan kesadaran keamanan (`textContent` vs `innerHTML`).

---

## ➡️ Lanjut ke Bagian 9

Semua manipulasi sejauh ini terjadi otomatis saat halaman dimuat. Sekarang saatnya membuat perubahan terjadi SAAT PENGGUNA BERINTERAKSI — event listener.

**[Lanjut ke Bagian 9: Event Listener →](view.html?file=materi/week-07/materi-9.md)**

[← Kembali ke Bagian 7](view.html?file=materi/week-07/materi-7.md) | [Daftar Isi](view.html?file=materi/week-07/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 7, Bagian 8/11</i></p>
