📍 **Bagian 8 dari 11** — Minggu 3: CSS Fundamentals & Visual Hierarchy
[← Bagian 7](view.html?file=materi/week-03/materi-7.md) | [Daftar Isi](view.html?file=materi/week-03/materi.md)

---

# LANGKAH 8 — STYLING ELEMEN INTERAKTIF DASAR (35 menit)

## Empat Pseudo-Class Link yang Wajib Dipahami Urutannya

Link (`<a>`) punya 4 "keadaan" yang bisa di-style beda-beda:

```css
a:link { color: #6f4e37; }        /* belum pernah dikunjungi */
a:visited { color: #9b7653; }     /* sudah pernah dikunjungi */
a:hover { color: #c9a876; }       /* kursor mouse di atasnya */
a:active { color: #4a3425; }      /* sedang diklik (durasinya sepersekian detik) */
```

⚠️ **Urutan penulisan ini PENTING** — karena CSS specificity-nya sama (sama-sama pseudo-class, skor 10), urutan penulisan menentukan siapa yang menang kalau beberapa kondisi terjadi bersamaan (misal hover DAN visited di saat yang sama). Urutan yang benar disingkat **LVHA**: **L**ink, **V**isited, **H**over, **A**ctive. Kalau ditulis salah urutan (misal `:hover` sebelum `:visited`), efek hover bisa "kalah" oleh visited dan terasa tidak berfungsi — kesalahan yang cukup sering dialami pemula.

**👁️ Hasil di Browser** (coba hover di link ini):

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<a href="#" style="color:#6f4e37;">Hover di link ini untuk lihat perubahan warna</a>
</div>

## `:focus` — Sering Dilupakan, Padahal Krusial untuk Aksesibilitas

Ingat dari **W02 Bagian 9**: pengguna keyboard-only menavigasi pakai `Tab`, bukan mouse. `:focus` adalah pseudo-class yang aktif saat elemen sedang "dipilih" lewat keyboard (atau diklik):

```css
a:focus,
button:focus,
input:focus {
  outline: 3px solid #f1c40f;
  outline-offset: 2px;
}
```

⚠️ **JANGAN PERNAH** menulis `outline: none;` tanpa menggantinya dengan alternatif fokus yang jelas — ini salah satu pelanggaran aksesibilitas paling umum di web (banyak developer menghilangkan outline biru default karena "jelek", tanpa sadar mereka baru saja membuat website tidak bisa dinavigasi sama sekali oleh pengguna keyboard-only). Kalau mau ganti tampilan default, ganti dengan gaya lain (seperti contoh di atas), jangan dihilangkan begitu saja.

**Coba sekarang:** tekan `Tab` berulang kali di sembarang halaman web (tanpa sentuh mouse), perhatikan ada elemen yang mendapat highlight/garis saat difokus — itu `:focus` bekerja (atau bawaan browser kalau developer situsnya tidak mengatur ulang).

## Menghilangkan Bullet Default List untuk Nav

Ingat W02: `<nav>` idealnya berisi `<ul>`/`<li>` untuk daftar link (walau di W02 kita masih tulis `<a>` langsung tanpa list — sekarang saatnya rapikan). Secara default, `<ul>` punya bullet point dan indentasi bawaan browser yang biasanya TIDAK diinginkan untuk nav:

```css
nav ul {
  list-style: none;   /* hilangkan bullet */
  margin: 0;
  padding: 0;
  display: flex;      /* preview cepat, dibahas mendalam W04 — bikin item nav berjajar horizontal */
  gap: 16px;
}

nav a {
  text-decoration: none;
  color: white;
}
```

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<p><strong>Sebelum (default browser):</strong></p>
<ul>
<li><a href="#">Beranda</a></li>
<li><a href="#">Menu</a></li>
</ul>
<p><strong>Sesudah (list-style:none + flex):</strong></p>
<ul style="list-style:none;margin:0;padding:0;display:flex;gap:16px;">
<li><a href="#" style="text-decoration:none;color:#6f4e37;">Beranda</a></li>
<li><a href="#" style="text-decoration:none;color:#6f4e37;">Menu</a></li>
</ul>
</div>

> 💡 `display: flex` baru dibahas MENDALAM minggu depan (W04) — di sini kita pakai sekadarnya supaya nav terlihat rapi berjajar. Jangan khawatir kalau belum 100% paham cara kerjanya, itu memang topik minggu depan.

## Styling Tombol Dasar

```css
.tombol {
  display: inline-block;
  background-color: var(--warna-primary);
  color: white;
  padding: 12px 24px;
  border: none;
  border-radius: 6px;
  font-size: 1rem;
  cursor: pointer;       /* kursor jadi tangan saat hover, sinyal visual "ini bisa diklik" */
  text-decoration: none;  /* kalau tombolnya sebenarnya <a> yang di-style seperti button */
}

.tombol:hover {
  background-color: var(--warna-secondary);
}
```

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<button type="button" style="display:inline-block;background-color:#6f4e37;color:white;padding:12px 24px;border:none;border-radius:6px;font-size:1rem;cursor:pointer;">Hover di tombol ini</button>
</div>

`border-radius` melengkungkan sudut kotak — nilai lebih besar = lebih bulat. `cursor: pointer` mengubah kursor mouse jadi ikon tangan, memberi sinyal visual bahwa elemen itu bisa diklik (penting terutama untuk elemen yang aslinya bukan `<button>`/`<a>`, seperti `<div>` yang dibuat clickable lewat JavaScript nanti).

## Latihan Cepat (Project Personal)

**Coba sekarang** di `assets/css/blog.css`:
```css
nav ul {
  list-style: none;
  padding: 0;
  display: flex;
  gap: 12px;
}

nav a {
  text-decoration: none;
  color: white;
}

nav a:hover {
  text-decoration: underline;
}
```
Ubah `<nav>` di `blog-pribadi.html` supaya link-nya dibungkus `<ul>`/`<li>` (kalau belum), lalu terapkan CSS di atas.

## Terapkan ke Project Kamu

**Coba sekarang** rapikan nav dan tombol project UMKM kalian dengan CSS Variables dari Bagian 7:
```css
nav ul {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  gap: var(--spasi-md);
}

nav a {
  text-decoration: none;
  color: var(--warna-putih);
}

nav a:hover {
  text-decoration: underline;
}

.tombol {
  display: inline-block;
  background-color: var(--warna-primary);
  color: white;
  padding: var(--spasi-sm) var(--spasi-md);
  border: none;
  border-radius: 6px;
  cursor: pointer;
}

.tombol:hover {
  background-color: var(--warna-secondary);
}

.tombol:focus {
  outline: 3px solid var(--warna-secondary);
  outline-offset: 2px;
}
```
Tambahkan `class="tombol"` ke tombol submit form Hubungi Kami kalian dari W02.

### 🧩 Cek Pemahaman

**1. Urutan penulisan pseudo-class link yang benar (LVHA) adalah...**
- a) hover, active, link, visited
- b) link, visited, hover, active
- c) active, hover, visited, link
- d) Urutan tidak masalah, bebas

**2. Kenapa `outline: none;` tanpa alternatif dianggap pelanggaran aksesibilitas?**
- a) Membuat halaman loading lebih lambat
- b) Menghilangkan sinyal visual fokus bagi pengguna keyboard-only, membuat mereka tidak tahu elemen mana yang sedang aktif
- c) Tidak didukung browser modern
- d) Membuat CSS tidak valid

<details>
<summary>Lihat Jawaban</summary>

1. **b) link, visited, hover, active (LVHA)** — urutan ini penting karena specificity-nya sama, urutan penulisan menentukan siapa menang kalau beberapa kondisi aktif bersamaan.
2. **b)** — pengguna keyboard-only mengandalkan indikator fokus visual untuk tahu elemen mana yang sedang mereka "pilih" lewat Tab; menghilangkannya tanpa pengganti membuat navigasi keyboard jadi tidak mungkin dipakai.

</details>

> 🎯 **Milestone 8:** Nav dan tombol project UMKM kalian sekarang punya hover state yang jelas, bullet list dihilangkan dari nav, dan fokus keyboard tetap terlihat (tidak dihilangkan sembarangan).

---

## ➡️ Lanjut ke Bagian 9

Sebelum masuk ke layout mendalam minggu depan, ada satu konsep dasar yang perlu dipahami dulu: bagaimana `display` menentukan cara sebuah elemen "mengambil ruang" di halaman.

**[Lanjut ke Bagian 9: Display Dasar →](view.html?file=materi/week-03/materi-9.md)**

[← Kembali ke Bagian 7](view.html?file=materi/week-03/materi-7.md) | [Daftar Isi](view.html?file=materi/week-03/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 3, Bagian 8/11</i></p>
