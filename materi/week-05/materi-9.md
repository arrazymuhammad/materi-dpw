📍 **Bagian 9 dari 11** — Minggu 5: Advanced HTML & CSS: Membangun Website Multi-Halaman
[← Bagian 8](view.html?file=materi/week-05/materi-8.md) | [Daftar Isi](view.html?file=materi/week-05/materi.md)

---

# LANGKAH 9 — FOOTER LENGKAP (25 menit)

## Kenapa Footer Sering Diremehkan, Padahal Penting

Footer muncul di SETIAP halaman website kalian — artinya ini bagian yang pengunjung lihat paling BANYAK KALI dibanding bagian manapun. Footer yang cuma berisi "© 2026" (seperti project kalian sejak W02) membuang kesempatan besar untuk membantu navigasi dan membangun kepercayaan.

## Struktur Footer Multi-Kolom

```html
<footer class="bg-primary dark:bg-gray-800 text-white pt-12 pb-6 px-4">
  <div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">

    <div>
      <h3 class="font-semibold mb-3">Kedai Kopi Nusantara</h3>
      <p class="text-sm opacity-80">Kopi asli Nusantara dengan racikan modern, sejak 2020.</p>
    </div>

    <div>
      <h3 class="font-semibold mb-3">Navigasi</h3>
      <ul class="list-none p-0 space-y-2 text-sm opacity-80">
        <li><a href="index.html" class="hover:underline">Beranda</a></li>
        <li><a href="katalog.html" class="hover:underline">Menu</a></li>
        <li><a href="tentang.html" class="hover:underline">Tentang</a></li>
        <li><a href="kontak.html" class="hover:underline">Kontak</a></li>
      </ul>
    </div>

    <div>
      <h3 class="font-semibold mb-3">Kontak</h3>
      <address class="not-italic text-sm opacity-80 space-y-1">
        <p class="m-0">Jl. Merdeka No. 10, Ketapang</p>
        <p class="m-0"><a href="tel:081234567890" class="hover:underline">0812-3456-7890</a></p>
        <p class="m-0"><a href="mailto:halo@kedaikopinusantara.id" class="hover:underline">halo@kedaikopinusantara.id</a></p>
      </address>
    </div>

  </div>

  <div class="max-w-4xl mx-auto border-t border-white/20 pt-6 text-center text-sm opacity-70">
    <p class="m-0">&copy; 2026 Kedai Kopi Nusantara. Semua hak dilindungi.</p>
  </div>
</footer>
```

**Tiga kolom standar footer profesional:** (1) identitas singkat usaha, (2) navigasi/sitemap cepat, (3) info kontak — plus garis pemisah dan copyright di paling bawah.

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<div style="background:#6f4e37;color:white;padding:24px 16px;border-radius:8px;">
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:16px;">
<div><strong>Kedai Kopi Nusantara</strong><p style="font-size:0.85rem;opacity:0.8;margin:4px 0 0 0;">Kopi asli Nusantara sejak 2020.</p></div>
<div><strong>Navigasi</strong><p style="font-size:0.85rem;opacity:0.8;margin:4px 0 0 0;">Beranda · Menu · Tentang · Kontak</p></div>
<div><strong>Kontak</strong><p style="font-size:0.85rem;opacity:0.8;margin:4px 0 0 0;">0812-3456-7890</p></div>
</div>
<div style="border-top:1px solid rgba(255,255,255,0.2);padding-top:12px;text-align:center;font-size:0.85rem;opacity:0.7;">
&copy; 2026 Kedai Kopi Nusantara. Semua hak dilindungi.
</div>
</div>
</div>

## `border-white/20`: Border dengan Opacity

Sama seperti `bg-primary/10` dari Bagian 5, `border-white/20` berarti border putih dengan opacity 20% — garis pemisah HALUS, bukan garis putih solid yang terlalu mencolok di atas latar warna gelap.

## Footer Wajib Konsisten di SEMUA Halaman

⚠️ **Ingat lagi dari W02 Bagian 10** — footer (sama seperti nav) harus PERSIS SAMA di semua halaman. Dengan sekarang 5 halaman, disiplin ini makin penting — footer yang beda-beda di tiap halaman terlihat sangat tidak profesional dan membingungkan pengunjung.

## Latihan Cepat (Project Personal)

**Coba sekarang**, perluas footer `blog-pribadi.html` jadi 2 kolom sederhana (identitas + kontak):
```html
<footer class="bg-aksen text-white py-8 px-4 text-center">
  <p class="font-semibold mb-2">Ahmad Fauzi</p>
  <p class="text-sm opacity-80 mb-4">Mahasiswa TI POLITAP</p>
  <p class="text-xs opacity-60">&copy; 2026 Ahmad Fauzi</p>
</footer>
```

## Terapkan ke Project Kamu

**Coba sekarang**, bangun footer 3-kolom lengkap seperti contoh di atas (sesuaikan dengan info usaha kalian), lalu **SALIN PERSIS** footer itu ke SEMUA 5 halaman project UMKM kalian (`index.html`, `katalog.html`, `detail-produk.html`, `tentang.html`, `kontak.html`) — pastikan benar-benar identik di semuanya.

### 🧩 Cek Pemahaman

**1. Kenapa footer dianggap bagian penting, bukan cuma formalitas "© tahun"?**
- a) Footer muncul di setiap halaman, jadi bagian yang paling sering dilihat pengunjung — kesempatan besar untuk navigasi dan trust
- b) Footer wajib menurut standar HTML5
- c) Footer meningkatkan kecepatan loading
- d) Tidak ada alasan khusus, sekadar tradisi

**2. Sintaks `border-white/20` menghasilkan...**
- a) Border putih setebal 20px
- b) Border putih dengan opacity 20% (halus, tidak terlalu mencolok)
- c) 20 border terpisah
- d) Border berwarna abu-abu

<details>
<summary>Lihat Jawaban</summary>

1. **a)** — footer yang lengkap (navigasi, kontak, identitas) memanfaatkan area yang paling sering dilihat pengunjung untuk membantu mereka menemukan info penting, bukan sekadar formalitas hak cipta.
2. **b)** — sintaks `/20` pada class warna Tailwind (termasuk border) berarti opacity 20%, menghasilkan garis pemisah yang halus di atas latar berwarna.

</details>

> 🎯 **Milestone 9:** Project UMKM kalian punya footer 3-kolom lengkap yang IDENTIK di semua 5 halaman.

---

## ➡️ Lanjut ke Bagian 10

Semua halaman dan pola desain minggu ini sudah dibangun terpisah. Sekarang saatnya menyatukan semuanya jadi website 5 halaman yang benar-benar koheren.

**[Lanjut ke Bagian 10: Menyatukan Semua Halaman →](view.html?file=materi/week-05/materi-10.md)**

[← Kembali ke Bagian 8](view.html?file=materi/week-05/materi-8.md) | [Daftar Isi](view.html?file=materi/week-05/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 5, Bagian 9/11</i></p>
