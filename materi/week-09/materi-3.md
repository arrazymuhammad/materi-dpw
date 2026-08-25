📍 **Bagian 3 dari 11** — Minggu 9: JavaScript Lanjutan: Komponen Interaktif & Integrasi Proyek
[← Bagian 2](view.html?file=materi/week-09/materi-2.md) | [Daftar Isi](view.html?file=materi/week-09/materi.md)

---

# LANGKAH 3 — TAB COMPONENT (35 menit)

## Kapan Tab Berguna

Tab cocok untuk menampilkan BEBERAPA kelompok informasi TERKAIT dalam ruang yang sama, tanpa membuat halaman terlalu panjang. Contoh: di halaman Detail Produk, kalian bisa punya tab "Deskripsi", "Spesifikasi", "Ulasan" — pengunjung memilih mana yang ingin dilihat, tanpa scroll panjang membaca semuanya sekaligus.

## Struktur HTML Tab

```html
<div>
  <!-- Tombol tab -->
  <div class="flex border-b border-gray-200 dark:border-gray-700">
    <button class="tab-btn active px-4 py-2 font-semibold border-b-2 border-primary text-primary" data-tab="deskripsi">Deskripsi</button>
    <button class="tab-btn px-4 py-2 font-semibold text-gray-500" data-tab="spesifikasi">Spesifikasi</button>
    <button class="tab-btn px-4 py-2 font-semibold text-gray-500" data-tab="ulasan">Ulasan</button>
  </div>

  <!-- Konten tab -->
  <div class="tab-content" id="tab-deskripsi">
    <p class="p-4 text-gray-700 dark:text-gray-300">Espresso premium dipadukan dengan susu segar dan gula aren asli.</p>
  </div>
  <div class="tab-content hidden" id="tab-spesifikasi">
    <p class="p-4 text-gray-700 dark:text-gray-300">Ukuran: Regular (250ml) / Large (350ml)</p>
  </div>
  <div class="tab-content hidden" id="tab-ulasan">
    <p class="p-4 text-gray-700 dark:text-gray-300">⭐⭐⭐⭐⭐ "Enak banget, langganan tiap pagi!"</p>
  </div>
</div>
```

## Atribut `data-*`: Menyimpan Data Custom di HTML

Perhatikan atribut `data-tab="deskripsi"` — ini **data attribute**, cara resmi HTML5 menyimpan informasi TAMBAHAN pada elemen yang tidak punya atribut bawaan untuk itu. Aturannya: SELALU diawali `data-`, nama setelahnya bebas kalian tentukan.

```js
const tombol = document.querySelector(".tab-btn");
console.log(tombol.dataset.tab); // "deskripsi" — akses lewat .dataset, camelCase otomatis
```

`element.dataset.namaAtribut` adalah cara JavaScript MEMBACA data attribute — kalau HTML-nya `data-tab`, JS membacanya lewat `dataset.tab`. Kalau HTML-nya `data-nama-produk` (pakai tanda minus), JS membacanya `dataset.namaProduk` (otomatis jadi camelCase, ingat konvensi dari **W07 Bagian 2**).

## JavaScript: Logika Perpindahan Tab

```js
const tabButtons = document.querySelectorAll(".tab-btn");
const tabContents = document.querySelectorAll(".tab-content");

tabButtons.forEach(function (button) {
  button.addEventListener("click", function () {
    // 1. Sembunyikan SEMUA konten tab dulu
    tabContents.forEach(function (content) {
      content.classList.add("hidden");
    });

    // 2. Hapus style "aktif" dari SEMUA tombol
    tabButtons.forEach(function (btn) {
      btn.classList.remove("active", "border-primary", "text-primary");
      btn.classList.add("text-gray-500");
    });

    // 3. Tampilkan HANYA konten yang sesuai tombol yang diklik
    const targetId = "tab-" + button.dataset.tab;
    document.querySelector("#" + targetId).classList.remove("hidden");

    // 4. Beri style "aktif" HANYA ke tombol yang diklik
    button.classList.add("active", "border-primary", "text-primary");
    button.classList.remove("text-gray-500");
  });
});
```

**Pola "reset semua, lalu aktifkan satu"** ini SANGAT umum di komponen UI (tab, accordion eksklusif di Bagian 4, dst) — daripada mencoba melacak "mana yang sebelumnya aktif", lebih SEDERHANA dan lebih AMAN dari bug untuk: (1) matikan/sembunyikan SEMUA dulu, (2) baru nyalakan/tampilkan SATU yang dipilih.

👁️ **Sebelum/Sesudah:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<div style="display:flex;border-bottom:1px solid #e5e7eb;">
<div style="padding:8px 16px;font-weight:600;border-bottom:2px solid #6f4e37;color:#6f4e37;">Deskripsi</div>
<div style="padding:8px 16px;font-weight:600;color:#9ca3af;">Spesifikasi</div>
<div style="padding:8px 16px;font-weight:600;color:#9ca3af;">Ulasan</div>
</div>
<p style="padding:16px 0 0 0;color:#555;">Espresso premium dipadukan dengan susu segar dan gula aren asli.</p>
<hr style="margin:12px 0;border-color:#e5e7eb;">
<p style="font-size:0.85rem;color:#888;">↑ setelah klik "Spesifikasi", konten di atas akan berganti dan tab itu yang bergaris bawah coklat</p>
</div>

## Latihan Cepat (Project Personal)

**Coba sekarang**, tambahkan tab sederhana ke `blog-pribadi.html` (misalnya "Tentang" / "Portofolio" / "Kontak") dengan pola yang sama.

## Terapkan ke Project Kamu

**Coba sekarang**, bangun tab component di `detail-produk.html` project UMKM kalian (Deskripsi / Spesifikasi / Ulasan, atau kategori lain yang relevan dengan produk kalian).

### 🧩 Cek Pemahaman

**1. Bagaimana cara JavaScript membaca atribut `data-tab="deskripsi"` pada sebuah elemen?**
- a) `elemen.getAttribute("tab")`
- b) `elemen.dataset.tab`
- c) `elemen.tab`
- d) `elemen.data("tab")`

**2. Kenapa pola "sembunyikan/nonaktifkan SEMUA dulu, baru aktifkan SATU" dianggap pendekatan yang lebih aman untuk komponen seperti tab?**
- a) Lebih cepat dieksekusi komputer
- b) Tidak perlu melacak "mana yang sebelumnya aktif" secara manual, mengurangi kemungkinan bug tampilan tidak sinkron
- c) Menghemat baris kode
- d) Wajib menurut Tailwind

<details>
<summary>Lihat Jawaban</summary>

1. **b) `elemen.dataset.tab`** — atribut `data-tab` diakses lewat properti `.dataset.tab` di JavaScript.
2. **b)** — dengan mereset semua ke kondisi awal lalu mengaktifkan cuma satu, tidak ada risiko dua state aktif bersamaan atau state lama yang "nyangkut" karena lupa dinonaktifkan.

</details>

> 🎯 **Milestone 3:** Project UMKM kalian punya tab component yang berfungsi di halaman Detail Produk, dengan konten yang berganti sesuai tombol yang diklik.

---

## ➡️ Lanjut ke Bagian 4

Sekarang kita perbarui accordion dari W07 supaya bersifat EKSKLUSIF — cuma satu item terbuka dalam satu waktu.

**[Lanjut ke Bagian 4: Accordion Eksklusif →](view.html?file=materi/week-09/materi-4.md)**

[← Kembali ke Bagian 2](view.html?file=materi/week-09/materi-2.md) | [Daftar Isi](view.html?file=materi/week-09/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 9, Bagian 3/11</i></p>
