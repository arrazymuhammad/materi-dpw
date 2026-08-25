📍 **Bagian 5 dari 11** — Minggu 6: HTML & CSS Lanjutan: Antarmuka Halaman Admin/Manage
[← Bagian 4](view.html?file=materi/week-06/materi-4.md) | [Daftar Isi](view.html?file=materi/week-06/materi.md)

---

# LANGKAH 5 — BADGE STATUS DI TABEL (25 menit)

## Badge di Konteks Admin: Status Stok

Ingat pola badge dari **W05 Bagian 5** (Promo, Baru, Habis) — di halaman admin, badge berfungsi sedikit berbeda: menandai STATUS KETERSEDIAAN produk supaya pemilik usaha bisa langsung tahu produk mana yang perlu di-restock, tanpa membaca detail satu-satu.

## Menambahkan Badge ke Kolom Status

```html
<td class="p-3">
  <span class="inline-block bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400 text-xs font-semibold px-2 py-1 rounded-full">Tersedia</span>
</td>
```

```html
<td class="p-3">
  <span class="inline-block bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400 text-xs font-semibold px-2 py-1 rounded-full">Habis</span>
</td>
```

```html
<td class="p-3">
  <span class="inline-block bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400 text-xs font-semibold px-2 py-1 rounded-full">Stok Sedikit</span>
</td>
```

Perhatikan pola warna: `bg-green-100 text-green-700` — warna LATAR sangat muda (`-100`) dengan warna TEKS lebih pekat (`-700`) dari palet warna yang SAMA. Ini pola badge modern yang lebih lembut dibanding badge warna solid dari W05 — cocok untuk konteks admin yang butuh "tenang dipandang" karena dilihat berulang kali sepanjang hari kerja (beda dengan badge promo di halaman publik yang justru sengaja mencolok untuk menarik perhatian sesaat).

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<span style="display:inline-block;background:#dcfce7;color:#15803d;font-size:0.75rem;font-weight:600;padding:4px 10px;border-radius:9999px;margin-right:8px;">Tersedia</span>
<span style="display:inline-block;background:#fef9c3;color:#a16207;font-size:0.75rem;font-weight:600;padding:4px 10px;border-radius:9999px;margin-right:8px;">Stok Sedikit</span>
<span style="display:inline-block;background:#fee2e2;color:#b91c1c;font-size:0.75rem;font-weight:600;padding:4px 10px;border-radius:9999px;">Habis</span>
</div>

## Kenapa Warna Konsisten Antar Halaman Penting

Perhatikan: warna HIJAU untuk "positif/tersedia" dan MERAH untuk "negatif/habis" adalah konvensi universal yang hampir semua pengguna sudah paham secara intuitif (seperti lampu lalu lintas). **Jangan membalik konvensi ini** (misalnya pakai merah untuk "tersedia") — itu akan membingungkan pengguna karena melanggar ekspektasi yang sudah terbentuk secara budaya.

## Latihan Cepat (Project Personal)

Opsional — kalau tertarik latihan pola warna badge status, boleh terapkan di tabel draft blog fiktif dari Bagian 4 (misal status "Draft"/"Terbit").

## Terapkan ke Project Kamu

**Coba sekarang**, isi kolom Status di SETIAP baris tabel `admin/produk.html` kalian dengan badge yang sesuai (Tersedia/Stok Sedikit/Habis) — variasikan statusnya supaya tabel kalian menunjukkan campuran ketiga kondisi, bukan semuanya "Tersedia".

### 🧩 Cek Pemahaman

**1. Kenapa badge di tabel admin biasanya memakai warna latar lembut (`bg-green-100`) alih-alih warna solid seperti badge Promo di halaman publik?**
- a) Warna lembut lebih murah untuk di-render
- b) Konteks admin dilihat berulang sepanjang hari kerja, warna solid mencolok akan melelahkan mata; warna lembut lebih "tenang dipandang"
- c) Tailwind tidak mendukung warna solid di tabel
- d) Tidak ada alasan khusus

**2. Kenapa TIDAK disarankan membalik konvensi warna (misal merah untuk "tersedia", hijau untuk "habis")?**
- a) Secara teknis tidak memungkinkan
- b) Melanggar ekspektasi intuitif pengguna yang sudah terbentuk (hijau=positif, merah=negatif, seperti lampu lalu lintas)
- c) Tailwind akan menampilkan error
- d) Warna itu tidak tersedia di Tailwind

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — badge admin dilihat berulang kali dalam sesi kerja panjang, warna lembut mengurangi kelelahan visual dibanding warna solid mencolok yang cocok untuk menarik perhatian sesaat di halaman publik.
2. **b)** — asosiasi warna hijau=aman/positif dan merah=bahaya/negatif adalah konvensi yang sudah sangat kuat tertanam secara budaya; membaliknya membingungkan pengguna tanpa alasan jelas.

</details>

> 🎯 **Milestone 5:** Tabel produk kalian sekarang menunjukkan status ketersediaan yang jelas lewat badge warna yang konsisten dan intuitif.

---

## ➡️ Lanjut ke Bagian 6

Kolom Aksi masih kosong. Sekarang kita tambahkan tombol Edit dan Hapus — jantung dari fungsi manajemen (walau logikanya belum aktif).

**[Lanjut ke Bagian 6: Tombol Aksi (Edit/Hapus) →](view.html?file=materi/week-06/materi-6.md)**

[← Kembali ke Bagian 4](view.html?file=materi/week-06/materi-4.md) | [Daftar Isi](view.html?file=materi/week-06/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 6, Bagian 5/11</i></p>
