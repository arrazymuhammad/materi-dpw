📍 **Bagian 10 dari 11** — Minggu 10: JavaScript Lanjutan: Array, Object, Render List, Search/Filter & Fetch API/JSON
[← Bagian 9](view.html?file=materi/week-10/materi-9.md) | [Daftar Isi](view.html?file=materi/week-10/materi.md)

---

# LANGKAH 10 — MENGAMBIL DATA PRODUK DARI FILE JSON (30 menit)

## Memindahkan Data Keluar dari Kode

Sejauh ini `dataProduk` DITULIS LANGSUNG di `main.js` (Bagian 3) — kalian harus EDIT KODE JAVASCRIPT untuk mengubah data. Sekarang kita pisahkan data ke FILE JSON terpisah — langkah kecil tapi PENTING menuju cara data akan dikelola nanti (lewat database, W12+): **kode (logika) terpisah dari data (isi)**.

## Membuat File `produk.json`

**Coba sekarang**, buat file baru `assets/data/produk.json`:

```json
[
  {
    "id": 1,
    "nama": "Kopi Susu Gula Aren",
    "kategori": "Kopi Susu",
    "harga": 18000,
    "deskripsi": "Espresso, susu segar, gula aren asli.",
    "gambar": "assets/img/kopi-susu-gula-aren.svg"
  },
  {
    "id": 2,
    "nama": "Americano",
    "kategori": "Kopi Hitam",
    "harga": 15000,
    "deskripsi": "Espresso murni dengan air panas.",
    "gambar": "assets/img/americano.svg"
  }
]
```

⚠️ **Perhatikan perbedaan penting dari kode JavaScript biasa:** dalam file `.json` MURNI, SEMUA nama property WAJIB pakai tanda kutip ganda (`"nama"`, bukan `nama`), dan file `.json` **tidak boleh** ada komentar atau kode JavaScript apapun — HANYA data murni (ingat perbedaan JSON vs object JS dari **Bagian 8**).

## JavaScript: Fetch dari File Lokal

```js
async function muatDataProduk() {
  try {
    const response = await fetch("assets/data/produk.json");
    const data = await response.json();

    dataProduk = data; // simpan ke variabel global supaya bisa dipakai search/filter/sort
    renderProduk(dataProduk); // render begitu data sudah datang
  } catch (error) {
    console.error("Gagal memuat data produk:", error);
  }
}

let dataProduk = []; // mulai KOSONG, akan diisi setelah fetch berhasil
muatDataProduk();
```

Perhatikan `dataProduk` sekarang dideklarasikan dengan `let` (BUKAN `const` seperti sebelumnya) dan mulai KOSONG (`[]`) — karena nilainya akan DIISI NANTI setelah `fetch()` berhasil, bukan langsung saat kode dibaca. Ini konsekuensi dari sifat ASYNCHRONOUS (**Bagian 9**): kode SETELAH `muatDataProduk()` dipanggil TIDAK menunggu data selesai dimuat, jadi kita HARUS memanggil `renderProduk()` DI DALAM function `async` itu sendiri, SETELAH `await` selesai — bukan di luar/setelahnya.

⚠️ **WAJIB diakses lewat `http://localhost/...` (Laragon), BUKAN `file:///`** — ingat dari **W01 Bagian 8** dan disinggung lagi di **Bagian 8** minggu ini: `fetch()` untuk file lokal TIDAK BERFUNGSI sama sekali lewat `file:///` karena alasan keamanan browser (disebut kebijakan CORS, akan lebih masuk akal nanti). Ini SALAH SATU alasan KUAT kenapa course ini konsisten mengarahkan kalian selalu pakai Laragon sejak W01.

👁️ **Sebelum/Sesudah:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<p><strong>Sebelum data dimuat (sesaat, sangat cepat):</strong> Katalog kosong/loading</p>
<p><strong>Setelah <code>fetch()</code> berhasil (hitungan milidetik kemudian):</strong> Semua produk muncul, persis seperti sebelumnya — tapi sekarang datanya berasal dari FILE TERPISAH, bukan ditulis langsung di kode JS</p>
</div>

## Bonus: Indikator Loading (Praktik Baik, Opsional)

```js
async function muatDataProduk() {
  const container = document.querySelector("#katalog-container");
  if (container) container.innerHTML = `<p class="col-span-full text-center py-8">Memuat produk...</p>`;

  try {
    const response = await fetch("assets/data/produk.json");
    const data = await response.json();
    dataProduk = data;
    renderProduk(dataProduk);
  } catch (error) {
    console.error("Gagal memuat data produk:", error);
    if (container) container.innerHTML = `<p class="col-span-full text-center py-8 text-red-500">Gagal memuat produk.</p>`;
  }
}
```

Untuk data LOKAL kecil seperti ini, loading biasanya SANGAT cepat (nyaris tidak terlihat) — tapi kebiasaan menampilkan indikator loading + pesan error PENTING dibiasakan sejak sekarang, karena nanti data dari DATABASE (W12+) atau API SUNGGUHAN bisa butuh waktu lebih lama, dan koneksi bisa gagal.

## Latihan Cepat (Project Personal)

**Coba sekarang**, pindahkan `dataHobi` kalian ke file `assets/data/hobi.json`, lalu `fetch()` dan render dengan pola yang sama.

## Terapkan ke Project Kamu

**Coba sekarang**:
1. Buat `assets/data/produk.json`, pindahkan SEMUA `dataProduk` kalian ke sana (format JSON, tanda kutip ganda).
2. Ubah `assets/js/main.js` supaya `dataProduk` diisi lewat `fetch()` (bukan ditulis langsung lagi).
3. Refresh via `http://localhost/<nama-proyek>/` (BUKAN Live Server) — pastikan katalog tetap muncul seperti sebelumnya, dan search/filter/sort MASIH berfungsi normal.

### 🧩 Cek Pemahaman

**1. Kenapa file `produk.json` HARUS memakai tanda kutip ganda pada SEMUA nama property?**
- a) Supaya lebih mudah dibaca manusia
- b) Itu aturan format JSON standar — beda dari object JavaScript biasa yang bisa tanpa tanda kutip
- c) Tidak wajib, itu opsional
- d) Supaya file lebih kecil ukurannya

**2. Kenapa `fetch()` untuk file lokal TIDAK berfungsi kalau diakses lewat `file:///`?**
- a) File JSON tidak didukung browser
- b) Kebijakan keamanan browser (CORS) memblokir fetch lewat file:///, harus lewat server sungguhan seperti Laragon (http://localhost/)
- c) Ukuran file terlalu besar
- d) JavaScript tidak mendukung JSON

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — format JSON standar mewajibkan semua nama property (key) ditulis dengan tanda kutip ganda; ini bukan sekadar gaya penulisan, tapi ATURAN format yang harus diikuti supaya file JSON valid dan bisa di-parse.
2. **b)** — browser modern menerapkan kebijakan keamanan (CORS) yang memblokir `fetch()` ke file lokal lewat protokol `file:///`; harus diakses lewat server sungguhan (Apache via Laragon, `http://localhost/`) supaya berfungsi.

</details>

> 🎯 **Milestone 10:** Data produk project UMKM kalian sekarang berasal dari file JSON terpisah, diambil lewat `fetch()` — langkah nyata menuju arsitektur data yang akan dipakai lagi (dengan sumber berbeda) mulai W13.

---

## ➡️ Lanjut ke Bagian 11

Minggu paling teknis sejauh ini sudah selesai — dari array of objects sampai fetch data JSON sungguhan. Bagian terakhir merangkum semuanya, plus diskusi, quiz, dan tugas mandiri.

**[Lanjut ke Bagian 11: Penutup — Ringkasan, Diskusi, Quiz & Tugas →](view.html?file=materi/week-10/materi-11.md)**

[← Kembali ke Bagian 9](view.html?file=materi/week-10/materi-9.md) | [Daftar Isi](view.html?file=materi/week-10/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 10, Bagian 10/11</i></p>
