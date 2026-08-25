📍 **Bagian 2 dari 11** — Minggu 6: HTML & CSS Lanjutan: Antarmuka Halaman Admin/Manage
[← Bagian 1](view.html?file=materi/week-06/materi.md) | [Daftar Isi](view.html?file=materi/week-06/materi.md)

---

# LANGKAH 2 — LAYOUT DASHBOARD DENGAN SIDEBAR (40 menit)

## Anatomi Layout Dashboard Standar

Hampir SEMUA dashboard admin (WordPress, Shopify, panel hosting, dst) memakai pola layout yang sama:

```
┌─────────┬──────────────────────────┐
│         │   Topbar (opsional)       │
│ Sidebar ├──────────────────────────┤
│  Nav    │                            │
│         │   Konten Utama            │
│         │   (tabel, form, dst)      │
│         │                            │
└─────────┴──────────────────────────┘
```

Sidebar tetap terlihat di sisi kiri SELAMA pengguna berpindah antar halaman admin — memberi akses cepat ke semua fitur tanpa harus scroll ke atas mencari nav.

## Membangun Layout dengan Flexbox

```html
<body class="bg-gray-50 dark:bg-gray-900">
  <div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-primary dark:bg-gray-800 text-white p-4 flex-shrink-0">
      <h2 class="text-xl font-bold mb-6">Admin Kedai Kopi</h2>
      <nav aria-label="Navigasi admin">
        <ul class="list-none p-0 space-y-1">
          <li><a href="dashboard.html" class="block px-3 py-2 rounded-lg hover:bg-white/10">📊 Dashboard</a></li>
          <li><a href="produk.html" class="block px-3 py-2 rounded-lg bg-white/20 font-semibold">☕ Produk</a></li>
        </ul>
      </nav>
      <a href="../index.html" class="block mt-8 text-sm opacity-70 hover:opacity-100">← Kembali ke Website</a>
    </aside>

    <!-- Konten Utama -->
    <main class="flex-grow p-6">
      <h1 class="text-2xl font-bold mb-6">Dashboard</h1>
      <!-- isi halaman di sini -->
    </main>

  </div>
</body>
```

| Bagian | Fungsi |
|--------|--------|
| `flex min-h-screen` pada wrapper | Sidebar dan konten berjajar horizontal, tinggi minimal SATU LAYAR PENUH (`min-h-screen`) supaya sidebar tetap "menempel" walau kontennya pendek |
| `w-64` pada `<aside>` | Sidebar lebar TETAP 16rem — tidak ikut menyusut/melebar |
| `flex-shrink-0` | Mencegah sidebar "diperas" mengecil kalau konten utama sempit (ingat konsep `flex-grow`/`flex-shrink` dari W04 Bagian 3) |
| `flex-grow` pada `<main>` | Konten utama MENGISI seluruh ruang tersisa (kebalikan dari sidebar yang tetap) |

**👁️ Hasil di Browser** (preview disederhanakan skalanya):

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<div style="display:flex;min-height:200px;">
<div style="width:140px;background:#6f4e37;color:white;padding:12px;flex-shrink:0;">
<strong style="font-size:0.9rem;">Admin Kedai Kopi</strong>
<div style="margin-top:12px;font-size:0.8rem;">📊 Dashboard<br><br>☕ Produk</div>
</div>
<div style="flex-grow:1;background:#f9fafb;padding:16px;">
<h1 style="font-size:1.1rem;margin:0;">Dashboard</h1>
<p style="color:#888;font-size:0.85rem;">Konten utama di sini...</p>
</div>
</div>
</div>

## Responsive Dashboard: Apa yang Terjadi di Mobile?

⚠️ **Sidebar lebar tetap (`w-64`) di layar HP kecil akan memakan terlalu banyak ruang.** Solusi sederhana untuk semester ini (solusi lengkap dengan toggle sidebar butuh JavaScript, baru W07+):

```html
<aside class="w-full md:w-64 md:flex-shrink-0 ...">
```

Dengan `w-full md:w-64`, sidebar mengambil LEBAR PENUH di mobile (tersusun di ATAS konten, bukan di samping — karena `flex` di mobile bisa diarahkan jadi kolom), dan baru jadi sidebar sungguhan (lebar tetap, di samping) mulai breakpoint `md:`. Gabungkan dengan `flex-col md:flex-row` di wrapper:

```html
<div class="flex flex-col md:flex-row min-h-screen">
```

**Coba sekarang:** terapkan pola di atas, lalu uji dengan Device Toolbar — perhatikan sidebar pindah dari "menumpuk di atas" (mobile) jadi "di samping" (desktop).

## Menyorot Menu Aktif

Perhatikan di contoh sidebar, link "Produk" punya class tambahan `bg-white/20 font-semibold` — menandakan itu halaman yang SEDANG dibuka (mirip prinsip `aria-current="page"` di breadcrumb, W05 Bagian 1). Untuk sekarang (HTML statis), kalian ATUR MANUAL class ini berbeda di tiap file (halaman Dashboard punya menu "Dashboard" yang disorot, halaman Produk punya menu "Produk" yang disorot, dst) — nanti mulai W11 (PHP), ini bisa dibuat OTOMATIS berdasarkan halaman mana yang sedang diakses.

## Latihan Cepat (Project Personal)

Opsional minggu ini — kalau ingin latihan, coba bangun kerangka sidebar sederhana untuk "Kelola Postingan" fiktif di folder `dpw` terpisah, sekadar melatih pola Flexbox sidebar+konten.

## Terapkan ke Project Kamu

**Coba sekarang**, buat kerangka layout sidebar di `admin/dashboard.html` dan `admin/produk.html` (2 halaman dulu, nanti diperluas ke form di bagian selanjutnya) — pastikan sidebar konsisten di keduanya, dengan menu aktif yang berbeda sesuai halamannya.

### 🧩 Cek Pemahaman

**1. Kenapa `<main>` di layout dashboard biasanya diberi `flex-grow`, sementara `<aside>` diberi `flex-shrink-0`?**
- a) Supaya keduanya sama lebar
- b) Sidebar (`flex-shrink-0`) tetap lebar tetap tidak mengecil, konten utama (`flex-grow`) mengisi semua ruang tersisa
- c) Supaya sidebar hilang di mobile
- d) Tidak ada bedanya

**2. Kenapa sidebar lebar tetap (`w-64`) bermasalah di layar mobile tanpa penyesuaian?**
- a) Tidak bermasalah sama sekali
- b) Akan memakan terlalu banyak ruang layar kecil, solusinya `w-full md:w-64` supaya penuh di mobile, tetap di desktop
- c) Tailwind tidak mendukung sidebar
- d) Sidebar wajib disembunyikan total di mobile

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — kombinasi ini memastikan sidebar tetap konsisten lebarnya sementara konten utama fleksibel mengisi ruang yang tersisa, pola standar layout dashboard.
2. **b)** — solusi sederhana (tanpa JS): `w-full` di mobile (default) supaya tidak memakan ruang berlebihan, baru `md:w-64` jadi sidebar sungguhan mulai breakpoint tablet ke atas.

</details>

> 🎯 **Milestone 2:** Kalian punya kerangka layout dashboard dengan sidebar yang responsif dan konsisten, siap diisi konten di bagian-bagian berikutnya.

---

## ➡️ Lanjut ke Bagian 3

Sebelum masuk ke isi dashboard, kita bangun dulu pintu masuknya — halaman Login.

**[Lanjut ke Bagian 3: Halaman Login →](view.html?file=materi/week-06/materi-3.md)**

[← Kembali ke Bagian 1](view.html?file=materi/week-06/materi.md) | [Daftar Isi](view.html?file=materi/week-06/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 6, Bagian 2/11</i></p>
