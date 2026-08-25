📍 **Bagian 8 dari 11** — Minggu 2: HTML5 Semantic Markup, Forms & Accessibility Basics
[← Bagian 7](view.html?file=materi/week-02/materi-7.md) | [Daftar Isi](view.html?file=materi/week-02/materi.md)

---

# LANGKAH 8 — VALIDASI FORM BAWAAN BROWSER (30 menit)

## Browser Sudah Bisa Validasi Tanpa JavaScript

Banyak pemula mengira validasi form (misal "field ini wajib diisi", "harus format email yang benar") selalu butuh JavaScript. Padahal HTML5 sudah punya atribut validasi bawaan yang berjalan otomatis di browser modern, **tanpa satu baris JavaScript pun**. Ini yang kita pelajari hari ini — validasi JavaScript custom (misal pesan error yang didesain sendiri) baru dibahas mulai W07.

## Atribut Validasi Bawaan

| Atribut | Fungsi | Contoh |
|---------|--------|--------|
| `required` | Field wajib diisi, tidak boleh kosong saat submit | `<input type="text" required>` |
| `minlength` / `maxlength` | Batas jumlah karakter minimal/maksimal | `<input maxlength="20">` |
| `min` / `max` | Batas nilai minimal/maksimal (untuk `number`, `date`) | `<input type="number" min="1" max="10">` |
| `pattern` | Pola regex yang harus dipenuhi | `<input pattern="[0-9]{10,13}" title="10-13 digit angka">` |
| `placeholder` | Teks contoh di dalam input (HILANG saat diketik — **bukan pengganti label**) | `<input placeholder="contoh: 081234567890">` |
| `disabled` | Field tidak bisa diisi/diklik sama sekali | `<input disabled>` |
| `readonly` | Field terlihat tapi tidak bisa diedit (nilainya tetap terkirim saat submit) | `<input readonly value="Sudah Terisi">` |

```html
<p>
  <label for="nama">Nama Lengkap</label><br>
  <input type="text" id="nama" name="nama" required minlength="3" placeholder="contoh: Ahmad Fauzi">
</p>

<p>
  <label for="email">Email</label><br>
  <input type="email" id="email" name="email" required placeholder="contoh: nama@email.com">
</p>

<p>
  <label for="hp">No. HP</label><br>
  <input type="tel" id="hp" name="hp" required pattern="[0-9]{10,13}" title="Masukkan 10-13 digit angka tanpa spasi">
</p>
```

**👁️ Coba Langsung di Sini** (form sungguhan, tervalidasi asli — klik "Kirim" TANPA mengisi apapun dulu, lihat pesan error bawaan browser muncul):

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<form>
<p>
<label for="demo-v-nama">Nama Lengkap</label><br>
<input type="text" id="demo-v-nama" required minlength="3" placeholder="contoh: Ahmad Fauzi">
</p>
<p>
<label for="demo-v-email">Email</label><br>
<input type="email" id="demo-v-email" required placeholder="contoh: nama@email.com">
</p>
<p>
<label for="demo-v-hp">No. HP</label><br>
<input type="tel" id="demo-v-hp" required pattern="[0-9]{10,13}" title="Masukkan 10-13 digit angka tanpa spasi">
</p>
<button type="submit">Kirim</button>
</form>
</div>

*(Catatan: kalau kalian isi SEMUA field dengan benar lalu submit, halaman modul ini akan reload karena form ini submit ke dirinya sendiri — itu normal, tinggal buka lagi Bagian 8 dari Daftar Isi. Yang penting: coba dulu submit KOSONG dan submit dengan format salah, itu inti dari demonya.)*

**Coba sekarang:** buat file uji coba `test-validasi.html` di folder `dpw`, isi dengan form di atas plus `<button type="submit">Kirim</button>`. Buka lewat Live Server, coba klik "Kirim" **tanpa mengisi apapun** — perhatikan browser otomatis menampilkan pesan error bawaan ("Please fill out this field") dan **mencegah form terkirim**, semua tanpa JavaScript.

## `placeholder` BUKAN Pengganti `label`

Ini kesalahan yang sangat sering ditemukan: developer pemula membuang `<label>` dan hanya mengandalkan `placeholder` karena "sudah keliatan kok field ini untuk apa".

❌ **Salah:**
```html
<input type="text" name="nama" placeholder="Nama Lengkap">
```

Masalahnya: begitu pengguna **mulai mengetik**, `placeholder` hilang — kalau mereka lupa isian mana yang sedang mereka isi (misal setelah scroll atau alih tab), tidak ada lagi petunjuk. Screen reader juga memperlakukan `placeholder` secara tidak konsisten dibanding `label` sungguhan.

✅ **Benar** (label tetap ada, placeholder cuma sebagai TAMBAHAN contoh format):
```html
<p>
  <label for="nama">Nama Lengkap</label><br>
  <input type="text" id="nama" name="nama" placeholder="contoh: Ahmad Fauzi">
</p>
```

## `pattern` dengan Regex Sederhana

Regex (regular expression) adalah "pola" untuk mencocokkan teks. Untuk minggu ini, kalian cukup tahu beberapa pola dasar yang sering dipakai (regex lengkap bukan topik wajib DPW1):

| Pattern | Artinya |
|---------|---------|
| `[0-9]{10,13}` | 10 sampai 13 digit angka |
| `[A-Za-z]+` | Huruf saja (besar/kecil), minimal 1 karakter |
| `[A-Za-z0-9]{5,}` | Huruf/angka campur, minimal 5 karakter |

Selalu sertakan atribut `title` berisi penjelasan pola dalam bahasa manusia — ini yang ditampilkan browser sebagai pesan error kalau `pattern` tidak cocok.

## Latihan Cepat (Project Personal)

**Coba sekarang** di `blog-pribadi.html`, tambahkan `required` ke input Nama dan Komentar pada form komentar dari Bagian 7:
```html
<p>
  <label for="nama-komentar">Nama</label><br>
  <input type="text" id="nama-komentar" name="nama" required minlength="3">
</p>

<p>
  <label for="komentar">Komentar</label><br>
  <textarea id="komentar" name="komentar" rows="3" required></textarea>
</p>
```
Uji coba: klik submit tanpa mengisi apapun, lalu coba isi nama cuma 1 huruf — perhatikan pesan error bawaan browser berubah sesuai jenis pelanggarannya (`required` vs `minlength`).

## Terapkan ke Project Kamu

**Coba sekarang** lengkapi form "Hubungi Kami" di `index.html` project UMKM kalian dengan atribut validasi:
```html
<p>
  <label for="nama">Nama</label><br>
  <input type="text" id="nama" name="nama" required minlength="3" placeholder="contoh: Ahmad Fauzi">
</p>

<p>
  <label for="email">Email</label><br>
  <input type="email" id="email" name="email" required placeholder="contoh: nama@email.com">
</p>

<p>
  <label for="hp">No. HP</label><br>
  <input type="tel" id="hp" name="hp" required pattern="[0-9]{10,13}" title="Masukkan 10-13 digit angka tanpa spasi" placeholder="contoh: 081234567890">
</p>

<p>
  <label for="pesan">Pesan</label><br>
  <textarea id="pesan" name="pesan" rows="4" required minlength="10"></textarea>
</p>
```

**Coba sekarang, uji manual:**
1. Klik "Kirim" tanpa mengisi apapun → semua field `required` harus menampilkan error.
2. Isi email dengan teks bukan format email (misal "asdf") → browser harus menolak dengan pesan spesifik format email.
3. Isi No. HP dengan huruf → browser harus menolak sesuai `pattern`.
4. Isi semua dengan benar → form seharusnya "siap terkirim" (walau belum ada tujuan sungguhan karena `action="#"`, minggu-minggu berikutnya kita hubungkan ke PHP).

### 🧩 Cek Pemahaman

**1. Kenapa `placeholder` TIDAK BOLEH menggantikan `<label>` sepenuhnya?**
- a) Placeholder tidak didukung browser lama
- b) Placeholder hilang begitu pengguna mulai mengetik, jadi tidak ada petunjuk lagi kalau mereka lupa isian yang sedang diisi
- c) Placeholder cuma bisa dipakai sekali per halaman
- d) Placeholder membuat form lebih lambat

**2. Atribut apa yang mencegah form ter-submit kalau sebuah field masih kosong?**
- a) `disabled`
- b) `readonly`
- c) `required`
- d) `hidden`

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — begitu pengguna mulai mengetik, placeholder hilang; kalau mereka lupa field mana yang sedang diisi (misal setelah scroll), tidak ada lagi petunjuk. `<label>` tetap terlihat sepanjang waktu.
2. **c) `required`** — mencegah submit sampai field itu diisi.

</details>

> 🎯 **Milestone 8:** Form kontak project UMKM kalian sudah tervalidasi otomatis oleh browser — submit gagal dengan pesan jelas kalau field wajib kosong, format email salah, atau nomor HP tidak sesuai pola, semua tanpa JavaScript.

---

## ➡️ Lanjut ke Bagian 9

Form sudah lengkap dan tervalidasi. Sekarang kita mundur sejenak dan mengaudit **seluruh** halaman dari sisi aksesibilitas secara menyeluruh — merangkum dan memperdalam prinsip-prinsip yang sudah kita sentuh sedikit-sedikit sejak Bagian 2.

**[Lanjut ke Bagian 9: Accessibility Basics →](view.html?file=materi/week-02/materi-9.md)**

[← Kembali ke Bagian 7](view.html?file=materi/week-02/materi-7.md) | [Daftar Isi](view.html?file=materi/week-02/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 2, Bagian 8/11</i></p>
