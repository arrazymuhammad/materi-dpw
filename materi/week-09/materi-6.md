📍 **Bagian 6 dari 11** — Minggu 9: JavaScript Lanjutan: Komponen Interaktif & Integrasi Proyek
[← Bagian 5](view.html?file=materi/week-09/materi-5.md) | [Daftar Isi](view.html?file=materi/week-09/materi.md)

---

# LANGKAH 6 — TOGGLE DARK MODE MANUAL (30 menit)

## Recap: Dark Mode Otomatis dari W04

Ingat dari **W04 Bagian 9** — dark mode kalian sejauh ini OTOMATIS mengikuti `prefers-color-scheme` (pengaturan OS). Ini bagus, tapi TIDAK memberi pengguna KONTROL — kalau OS mereka terang tapi mereka SEDANG ingin tema gelap (atau sebaliknya), mereka tidak bisa memaksanya. Sekarang kita tambahkan tombol toggle SUNGGUHAN.

## Mengubah Strategi Tailwind: dari `media` ke `class`

Secara default, Tailwind pakai strategi `media` (otomatis ikut OS). Untuk toggle MANUAL, kita ganti ke strategi `class` — dark mode aktif HANYA kalau elemen `<html>` punya class `dark`, dan KITA yang mengontrol class itu lewat JavaScript:

```html
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    darkMode: 'class',  // BARU — ganti dari default 'media' ke 'class'
    theme: {
      extend: {
        colors: { primary: '#6f4e37', secondary: '#c9a876' }
      }
    }
  }
</script>
```

⚠️ **Perhatian:** setelah mengubah ke `darkMode: 'class'`, dark mode TIDAK LAGI otomatis mengikuti OS — akan SELALU mode terang KECUALI kita tambahkan class `dark` ke `<html>` lewat JavaScript. Ini pertukaran yang disengaja: kita mengorbankan "otomatis ikut OS" demi mendapat "kontrol penuh lewat tombol".

## Struktur Tombol Toggle

```html
<button id="btn-dark-mode" aria-label="Ganti tema gelap/terang" class="text-xl">
  🌙
</button>
```

## JavaScript: Toggle Class `dark` di `<html>`

```js
const btnDarkMode = document.querySelector("#btn-dark-mode");
const html = document.documentElement; // documentElement = elemen <html>

btnDarkMode.addEventListener("click", function () {
  html.classList.toggle("dark");

  // Ganti ikon sesuai mode aktif
  const modeGelapAktif = html.classList.contains("dark");
  btnDarkMode.textContent = modeGelapAktif ? "☀️" : "🌙";
});
```

`document.documentElement` adalah cara mengambil elemen `<html>` itu sendiri (beda dari `document.body` yang mengambil `<body>`) — karena Tailwind memeriksa class `dark` di `<html>`, BUKAN di `<body>`.

👁️ **Sebelum/Sesudah:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<div style="display:flex;gap:16px;">
<div style="background:white;color:#1a1a1a;border-radius:8px;padding:16px;width:160px;text-align:center;">
<p style="margin:0 0 8px 0;">🌙</p>
<p style="margin:0;font-size:0.85rem;">Mode Terang (klik untuk gelap)</p>
</div>
<div style="background:#1f2937;color:#f3f4f6;border-radius:8px;padding:16px;width:160px;text-align:center;">
<p style="margin:0 0 8px 0;">☀️</p>
<p style="margin:0;font-size:0.85rem;">Mode Gelap (klik untuk terang)</p>
</div>
</div>
</div>

## Kenapa Preferensi Ini TIDAK Tersimpan Setelah Refresh (Sengaja)

**Coba sekarang:** klik toggle dark mode kalian, lalu REFRESH halaman — perhatikan kembali ke mode terang (default), walau tadi kalian sudah pilih mode gelap. Ini KETERBATASAN yang disengaja untuk semester ini: MENYIMPAN preferensi pengguna antar kunjungan butuh `localStorage` (menyimpan data di browser pengguna) — topik yang **sengaja tidak kita bahas** semester ini, karena begitu project kalian terhubung ke database sungguhan (mulai W12), cara menyimpan preferensi pengguna yang lebih tepat adalah lewat SERVER (session/database), bukan `localStorage` client-side. Untuk sekarang, cukup pahami MEKANISME toggle-nya — soal "ingat pilihan pengguna" adalah pengembangan lanjutan yang boleh kalian eksplorasi MANDIRI (opsional, di luar cakupan wajib).

## Latihan Cepat (Project Personal)

**Coba sekarang**, ubah `darkMode: 'class'` di config Tailwind `blog-pribadi.html`, tambahkan tombol toggle dengan pola yang sama.

## Terapkan ke Project Kamu

**Coba sekarang**, terapkan `darkMode: 'class'` dan tombol toggle ke SEMUA halaman publik project UMKM kalian — taruh tombol di header, dekat nav.

### 🧩 Cek Pemahaman

**1. Apa yang berubah saat `darkMode` di config Tailwind diganti dari `'media'` ke `'class'`?**
- a) Tidak ada perubahan
- b) Dark mode tidak lagi otomatis ikut OS, hanya aktif kalau `<html>` punya class `dark` yang dikontrol JavaScript
- c) Semua warna otomatis jadi gelap
- d) Tailwind berhenti berfungsi

**2. Kenapa preferensi dark mode toggle TIDAK tersimpan setelah refresh halaman minggu ini?**
- a) Itu bug yang belum diperbaiki
- b) Menyimpan preferensi butuh localStorage, yang sengaja tidak dibahas semester ini karena nanti preferensi pengguna akan disimpan lewat server/database (mulai W12+)
- c) Tailwind tidak mendukung penyimpanan preferensi
- d) Browser modern tidak mengizinkan penyimpanan

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — strategi `class` membuat dark mode dikontrol PENUH oleh keberadaan class `dark` pada `<html>`, bukan lagi otomatis mengikuti `prefers-color-scheme` OS.
2. **b)** — ini keterbatasan yang disengaja; `localStorage` sengaja tidak dibahas karena course ini mengarahkan penyimpanan data (termasuk nanti preferensi pengguna) lewat server-side setelah database dipelajari mulai W12.

</details>

> 🎯 **Milestone 6:** Project UMKM kalian sekarang punya tombol dark mode manual yang benar-benar berfungsi di semua halaman publik.

---

## ➡️ Lanjut ke Bagian 7

Sejauh ini kita menulis banyak kode JavaScript yang MIRIP di banyak tempat (event listener, classList toggle). Sekarang saatnya merapikan kode ini jadi function yang bisa dipakai ULANG.

**[Lanjut ke Bagian 7: Refactor JS Jadi Reusable →](view.html?file=materi/week-09/materi-7.md)**

[← Kembali ke Bagian 5](view.html?file=materi/week-09/materi-5.md) | [Daftar Isi](view.html?file=materi/week-09/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 9, Bagian 6/11</i></p>
