📍 **Bagian 6 dari 11** — Minggu 6: HTML & CSS Lanjutan: Antarmuka Halaman Admin/Manage
[← Bagian 5](view.html?file=materi/week-06/materi-5.md) | [Daftar Isi](view.html?file=materi/week-06/materi.md)

---

# LANGKAH 6 — TOMBOL AKSI (EDIT/HAPUS) (30 menit)

## Dua Aksi Paling Umum di Baris Tabel Admin

Setiap baris produk butuh cara cepat untuk **mengubah** (Edit) atau **menghapus** (Hapus) data itu. Ini bagian dari CRUD yang akan benar-benar berfungsi mulai **W14** — untuk sekarang kita bangun TOMBOLNYA saja.

## Struktur Tombol Aksi

```html
<td class="p-3">
  <div class="flex gap-2">
    <a href="edit-produk.html" class="text-blue-600 dark:text-blue-400 hover:underline text-sm font-medium">Edit</a>
    <span class="text-gray-300 dark:text-gray-600">|</span>
    <a href="#" class="text-red-600 dark:text-red-400 hover:underline text-sm font-medium">Hapus</a>
  </div>
</td>
```

Perhatikan: tombol **Edit** adalah `<a>` sungguhan (mengarah ke `edit-produk.html`, halaman nyata) — karena mengedit BERPINDAH ke halaman lain (ingat aturan `<a>` untuk berpindah, `<button>` untuk aksi, dari **W02 Bagian 4**). Tombol **Hapus** untuk sekarang juga `<a href="#">` (belum fungsional), tapi SECARA KONSEP nanti (mulai W14) akan berubah jadi `<button>` yang memicu konfirmasi dan request hapus — bukan berpindah halaman.

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<div style="display:flex;gap:8px;align-items:center;">
<a href="#" style="color:#2563eb;font-size:0.875rem;font-weight:500;">Edit</a>
<span style="color:#d1d5db;">|</span>
<a href="#" style="color:#dc2626;font-size:0.875rem;font-weight:500;">Hapus</a>
</div>
</div>

## Ikon Alternatif untuk Tombol Aksi (Opsional)

Beberapa dashboard memakai ikon (✏️ untuk edit, 🗑️ untuk hapus) alih-alih teks, untuk menghemat ruang di tabel padat:

```html
<div class="flex gap-3">
  <a href="edit-produk.html" aria-label="Edit produk" title="Edit" class="text-blue-600 hover:scale-110 transition-transform">✏️</a>
  <a href="#" aria-label="Hapus produk" title="Hapus" class="text-red-600 hover:scale-110 transition-transform">🗑️</a>
</div>
```

⚠️ **Penting untuk aksesibilitas:** kalau memakai ikon TANPA teks, `aria-label` WAJIB ada — tanpa itu, screen reader cuma membacakan emoji tanpa konteks jelas ("apa maksudnya gunting pensil ini?"). `title` juga membantu pengguna mouse melihat tooltip penjelasan saat hover.

## Preview Konfirmasi Hapus (Sekilas, Detail Nanti W07+)

Di dunia nyata, tombol Hapus BIASANYA memicu dialog konfirmasi ("Yakin ingin menghapus?") sebelum benar-benar menghapus — mencegah klik tidak sengaja yang merugikan. Ini butuh JavaScript (`confirm()` atau modal custom), topik yang baru kita pelajari mulai **W07**. Untuk sekarang, cukup pahami KONSEPNYA — kita akan kembali ke tombol Hapus ini nanti dan menambahkan konfirmasi sungguhan.

## Latihan Cepat (Project Personal)

Opsional — kalau tertarik latihan, tambahkan tombol Edit/Hapus fiktif ke tabel draft blog dari Bagian 4-5.

## Terapkan ke Project Kamu

**Coba sekarang**, isi kolom Aksi di SETIAP baris tabel `admin/produk.html` kalian dengan tombol Edit dan Hapus (pilih versi teks ATAU ikon, konsisten di semua baris).

### 🧩 Cek Pemahaman

**1. Kenapa tombol Edit sebaiknya berupa `<a>` (bukan `<button>`), sementara tombol Hapus nanti (W14) akan jadi `<button>`?**
- a) Tidak ada aturan khusus, bebas pilih
- b) Edit BERPINDAH ke halaman lain (cocok `<a>`), Hapus MELAKUKAN AKSI langsung tanpa berpindah halaman (cocok `<button>`)
- c) `<button>` tidak bisa dipakai di dalam tabel
- d) `<a>` selalu lebih baik untuk semua tombol aksi

**2. Kenapa `aria-label` wajib ada kalau tombol aksi cuma berupa ikon emoji tanpa teks?**
- a) Supaya ikon terlihat lebih besar
- b) Tanpa itu, screen reader cuma membacakan nama emoji tanpa konteks jelas tentang fungsi tombolnya
- c) Wajib menurut validasi HTML5
- d) Supaya ikon bisa diklik

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — sesuai aturan dari W02: `<a>` untuk berpindah (Edit membawa ke halaman form edit), `<button>` untuk melakukan aksi langsung (Hapus nanti memicu proses tanpa perlu berpindah halaman).
2. **b)** — tanpa `aria-label`, screen reader cuma membacakan simbol emoji ("pensil", "tong sampah") tanpa penjelasan fungsi tombol itu untuk apa dalam konteks halaman.

</details>

> 🎯 **Milestone 6:** Tabel produk kalian sekarang punya tombol Edit dan Hapus di setiap baris, lengkap dan accessible walau logikanya belum aktif.

---

## ➡️ Lanjut ke Bagian 7

Tombol Edit sudah ada tapi belum mengarah ke halaman yang benar-benar berguna. Sekarang kita bangun form untuk menambah produk baru — pola yang nanti dipakai ulang untuk form Edit di Bagian 8.

**[Lanjut ke Bagian 7: Form Tambah Produk →](view.html?file=materi/week-06/materi-7.md)**

[← Kembali ke Bagian 5](view.html?file=materi/week-06/materi-5.md) | [Daftar Isi](view.html?file=materi/week-06/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 6, Bagian 6/11</i></p>
