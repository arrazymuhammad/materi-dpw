📍 **Bagian 5 dari 11** — Minggu 9: JavaScript Lanjutan: Komponen Interaktif & Integrasi Proyek
[← Bagian 4](view.html?file=materi/week-09/materi-4.md) | [Daftar Isi](view.html?file=materi/week-09/materi.md)

---

# LANGKAH 5 — DROPDOWN & MENU MOBILE (40 menit)

## Masalah yang Belum Terpecahkan Sejak W04

Ingat dari **W06 Bagian 2**, kita sempat singgung: sidebar admin lebar tetap bermasalah di mobile, solusi sementara waktu itu cuma `w-full md:w-64` (menumpuk vertikal). Untuk NAV PUBLIK, masalah serupa terjadi: kalau nav punya banyak link (Beranda, Menu, Tentang, Kontak), di layar HP sempit ini bisa memenuhi seluruh header. Solusi standar: **menu hamburger** — ikon ☰ yang membuka/menutup menu saat diklik, HANYA muncul di layar kecil.

## Struktur HTML: Nav dengan Tombol Hamburger

```html
<header class="bg-primary dark:bg-gray-800 text-white p-4">
  <div class="max-w-4xl mx-auto flex justify-between items-center">
    <p class="text-xl font-bold m-0">Kedai Kopi Nusantara</p>

    <!-- Tombol hamburger, HANYA terlihat di mobile -->
    <button id="btn-menu-mobile" aria-label="Buka menu navigasi" aria-expanded="false" class="md:hidden text-2xl">
      ☰
    </button>

    <!-- Nav: tersembunyi di mobile (kecuali dibuka), SELALU terlihat di desktop -->
    <nav id="nav-menu" class="hidden md:block" aria-label="Navigasi utama">
      <ul class="list-none m-0 p-0 flex flex-col md:flex-row gap-2 md:gap-4">
        <li><a href="index.html" class="text-white no-underline hover:underline block py-2 md:py-0">Beranda</a></li>
        <li><a href="katalog.html" class="text-white no-underline hover:underline block py-2 md:py-0">Menu</a></li>
        <li><a href="tentang.html" class="text-white no-underline hover:underline block py-2 md:py-0">Tentang</a></li>
        <li><a href="kontak.html" class="text-white no-underline hover:underline block py-2 md:py-0">Kontak</a></li>
      </ul>
    </nav>
  </div>
</header>
```

| Class | Fungsi |
|-------|--------|
| `md:hidden` pada tombol hamburger | Tombol HANYA terlihat DI BAWAH breakpoint `md` (mobile) — otomatis hilang di desktop |
| `hidden md:block` pada `<nav>` | Nav tersembunyi DEFAULT (mobile), tapi SELALU terlihat mulai `md:` ke atas (desktop) — JavaScript nanti akan MENGUBAH status `hidden` ini KHUSUS di mobile |

## `aria-expanded`: Memberitahu Screen Reader Status Tombol

`aria-expanded="false"` pada tombol hamburger memberi tahu screen reader APAKAH menu sedang terbuka atau tertutup — WAJIB diperbarui lewat JavaScript setiap kali status berubah (lihat kode di bawah). Ini pola aksesibilitas standar untuk tombol yang mengontrol tampil/sembunyi elemen lain.

## JavaScript: Toggle Menu Mobile

```js
const btnMenu = document.querySelector("#btn-menu-mobile");
const navMenu = document.querySelector("#nav-menu");

btnMenu.addEventListener("click", function () {
  navMenu.classList.toggle("hidden");

  const sedangTerbuka = !navMenu.classList.contains("hidden");
  btnMenu.setAttribute("aria-expanded", sedangTerbuka);
  btnMenu.textContent = sedangTerbuka ? "✕" : "☰"; // ganti ikon jadi silang saat terbuka
});
```

Perhatikan `setAttribute("aria-expanded", sedangTerbuka)` — kita PERBARUI atributnya SETIAP kali di-klik, sinkron dengan status visual menu. Ini contoh KONKRET aksesibilitas yang bukan cuma "ditambahkan sekali lalu dilupakan", tapi terus dijaga sinkron dengan interaktivitas.

## Menutup Menu Otomatis Saat Link Diklik (UX yang Baik)

```js
const navLinks = navMenu.querySelectorAll("a");

navLinks.forEach(function (link) {
  link.addEventListener("click", function () {
    navMenu.classList.add("hidden");
    btnMenu.setAttribute("aria-expanded", "false");
    btnMenu.textContent = "☰";
  });
});
```

Tanpa ini, pengguna mobile yang klik link nav akan berpindah halaman TAPI menu tetap "terbuka" secara state (kalau nanti navigasi dipertahankan lewat cara lain) — kebiasaan baik: SELALU tutup menu setelah link diklik.

👁️ **Sebelum/Sesudah (simulasi tampilan mobile):**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;max-width:280px;">
<p><strong>Tertutup:</strong></p>
<div style="background:#6f4e37;color:white;padding:12px;border-radius:6px;display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
<span style="font-weight:600;">Kedai Kopi Nusantara</span><span style="font-size:1.3rem;">☰</span>
</div>
<p><strong>Terbuka:</strong></p>
<div style="background:#6f4e37;color:white;padding:12px;border-radius:6px;">
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
<span style="font-weight:600;">Kedai Kopi Nusantara</span><span style="font-size:1.3rem;">✕</span>
</div>
<div style="border-top:1px solid rgba(255,255,255,0.2);padding-top:8px;">Beranda<br>Menu<br>Tentang<br>Kontak</div>
</div>
</div>

## Latihan Cepat (Project Personal)

**Coba sekarang**, tambahkan menu hamburger ke `blog-pribadi.html` dengan pola lengkap di atas (toggle, `aria-expanded`, tutup otomatis saat link diklik).

## Terapkan ke Project Kamu

**Coba sekarang**, terapkan menu hamburger ke SEMUA halaman publik project UMKM kalian (`index.html`, `katalog.html`, `detail-produk.html`, `tentang.html`, `kontak.html`) — uji dengan Device Toolbar di ukuran mobile, pastikan tombol muncul, menu bisa dibuka/tutup, dan otomatis tertutup saat link diklik.

### 🧩 Cek Pemahaman

**1. Kenapa class `md:hidden` dipakai pada tombol hamburger?**
- a) Supaya tombol selalu tersembunyi
- b) Tombol hamburger HANYA relevan di mobile; mulai breakpoint md (desktop), nav sudah terlihat penuh jadi tombolnya tidak dibutuhkan
- c) `md:hidden` tidak berfungsi
- d) Supaya tombol lebih kecil

**2. Kenapa `aria-expanded` pada tombol hamburger harus DIPERBARUI setiap kali status menu berubah, bukan cuma ditulis sekali di HTML?**
- a) Supaya CSS berfungsi
- b) Supaya screen reader selalu tahu status TERKINI menu (terbuka/tertutup), bukan status yang sudah usang
- c) Wajib menurut validasi HTML5
- d) Tidak perlu diperbarui, cukup sekali saja

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — di layar desktop (mulai breakpoint `md`), nav sudah ditampilkan penuh secara horizontal (`md:block` pada nav), jadi tombol togglenya tidak diperlukan lagi dan disembunyikan.
2. **b)** — `aria-expanded` yang tidak diperbarui akan memberi informasi SALAH ke screen reader (misal bilang "tertutup" padahal sedang terbuka), membingungkan pengguna yang mengandalkan info itu.

</details>

> 🎯 **Milestone 5:** Semua halaman publik project UMKM kalian sekarang punya menu mobile yang benar-benar berfungsi dan accessible.

---

## ➡️ Lanjut ke Bagian 6

Sekarang kita tambahkan tombol yang memberi pengguna KONTROL manual atas tema halaman — dark mode toggle.

**[Lanjut ke Bagian 6: Toggle Dark Mode Manual →](view.html?file=materi/week-09/materi-6.md)**

[← Kembali ke Bagian 4](view.html?file=materi/week-09/materi-4.md) | [Daftar Isi](view.html?file=materi/week-09/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 9, Bagian 5/11</i></p>
