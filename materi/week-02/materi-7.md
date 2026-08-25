📍 **Bagian 7 dari 11** — Minggu 2: HTML5 Semantic Markup, Forms & Accessibility Basics
[← Bagian 6](view.html?file=materi/week-02/materi-6.md) | [Daftar Isi](view.html?file=materi/week-02/materi.md)

---

# LANGKAH 7 — FORM DASAR (45 menit)

## Kenapa Form Penting Banget

Coba pikirkan: login, daftar akun, checkout belanja, isi komentar, kirim pesan kontak — semuanya **form**. Form adalah satu-satunya cara utama pengguna **mengirim data** ke website (ingat lagi HTTP method `POST` dari W01 Bagian 5 — form-lah yang biasanya memicu request `POST` itu). Minggu ini kita belajar membangun form dengan struktur benar. Logika "apa yang terjadi setelah tombol submit diklik" baru masuk mulai W07 (JavaScript) dan W11 (PHP) — untuk sekarang fokus ke **struktur HTML form yang benar dan accessible**.

## Anatomi Form Dasar

```html
<form action="#" method="POST">
  <p>
    <label for="nama">Nama</label><br>
    <input type="text" id="nama" name="nama">
  </p>

  <button type="submit">Kirim</button>
</form>
```

Perhatikan pola `<p>` membungkus tiap pasangan label+input, dengan `<br>` di antara keduanya — ini bikin tiap field tersusun **rapi ke bawah**, bukan numpuk sebaris. Tanpa pembungkus blok apapun, `<label>` dan `<input>` sama-sama elemen **inline**, jadi browser akan menaruhnya berdampingan di baris yang sama (dan kalau ada banyak field, semuanya numpuk jadi satu paragraf besar yang berantakan). Pola `<p>`+`<br>` ini yang akan kita pakai konsisten di semua form sepanjang semester — nanti mulai minggu depan, CSS bisa merapikannya lebih jauh lagi (spacing, lebar kolom, dst), tapi fondasi HTML-nya harus rapi dulu dari sekarang.

| Bagian | Fungsi |
|--------|--------|
| `<form action="..." method="...">` | Pembungkus seluruh form. `action` = ke mana data dikirim (nanti PHP di W11), `method` = `GET` atau `POST` (ingat W01 Bagian 5 — data sensitif/banyak pakai `POST`) |
| `<label for="nama">` | Teks label. Atribut `for` **HARUS** cocok dengan `id` input yang dimaksud |
| `<input id="nama" name="nama">` | Kotak isian. `id` dipakai label untuk menghubungkan diri, `name` dipakai untuk mengirim data (nama field saat data diproses server nanti) |
| `<button type="submit">` | Tombol untuk mengirim form |

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<p>
<label for="demo-nama-1">Nama</label><br>
<input type="text" id="demo-nama-1" name="nama">
</p>
<button type="button">Kirim (nonaktif, cuma demo tampilan)</button>
</div>

*(Catatan: `<form>`-nya sengaja dilepas dan tombolnya diganti `type="button"` khusus untuk pratinjau di modul ini, supaya tidak memicu submit halaman modul ini sendiri saat diklik. Di kode kalian sendiri, tetap pakai `<form>` + `type="submit"` seperti pada kode di atas.)*

## `<label>` dan `for`/`id` — Ini WAJIB, Bukan Opsional

Ini salah satu kesalahan paling sering ditemukan di form buatan pemula: menulis teks label tanpa elemen `<label>` sungguhan, atau `<label>` tanpa `for` yang terhubung ke `id` input.

❌ **Salah** (label cuma teks biasa, tidak terhubung):
```html
<p>Nama</p>
<input type="text" name="nama">
```

✅ **Benar** (label terhubung lewat `for`/`id`):
```html
<label for="nama">Nama</label>
<input type="text" id="nama" name="nama">
```

**Kenapa ini penting, bukan cuma formalitas?** Dua alasan konkret:
1. **Aksesibilitas** — pengguna screen reader yang fokus ke input akan mendengar label-nya dibacakan otomatis. Tanpa `for`/`id` yang benar, mereka hanya dengar "text field, kosong" — tidak tahu field itu untuk apa.
2. **Area klik lebih besar** — dengan `<label>` yang terhubung benar, mengklik **teks label-nya** (bukan cuma kotak input-nya) akan otomatis fokus ke input tersebut. Coba buktikan sendiri sebentar lagi.

**Coba sekarang:** buka website apapun yang punya form (misal halaman login Instagram di browser desktop), klik langsung di atas TULISAN label (bukan kotak inputnya) — kalau form-nya dibuat dengan benar, kursor akan otomatis pindah ke input yang bersangkutan.

## Jenis-Jenis `<input type="...">`

HTML5 punya banyak tipe input, masing-masing memberi keyboard/validasi berbeda (penting terutama di HP):

| Tipe | Fungsi | Keyboard di HP |
|------|--------|-----------------|
| `text` | Teks bebas satu baris | Keyboard biasa |
| `email` | Alamat email | Keyboard dengan tombol `@` |
| `tel` | Nomor telepon | Keyboard numerik |
| `number` | Angka | Keyboard numerik dengan tombol +/- |
| `password` | Password (karakter disembunyikan) | Keyboard biasa, teks ditutup titik |
| `date` | Tanggal | Widget kalender bawaan browser |
| `checkbox` | Pilih 0/lebih dari beberapa opsi | - |
| `radio` | Pilih TEPAT 1 dari beberapa opsi | - |
| `file` | Upload file | Membuka file picker |
| `search` | Pencarian | Keyboard dengan tombol "search"/"cari" |
| `url` | Alamat website | Keyboard dengan tombol `/` dan `.com` |

```html
<p>
  <label for="email">Email</label><br>
  <input type="email" id="email" name="email">
</p>

<p>
  <label for="hp">No. HP</label><br>
  <input type="tel" id="hp" name="hp">
</p>

<fieldset>
  <legend>Metode Pembayaran</legend>
  <input type="radio" id="cash" name="pembayaran" value="cash">
  <label for="cash">Cash</label><br>

  <input type="radio" id="transfer" name="pembayaran" value="transfer">
  <label for="transfer">Transfer</label>
</fieldset>

<fieldset>
  <legend>Topping Tambahan</legend>
  <input type="checkbox" id="gula-aren" name="topping[]" value="gula-aren">
  <label for="gula-aren">Gula Aren</label><br>

  <input type="checkbox" id="boba" name="topping[]" value="boba">
  <label for="boba">Boba</label>
</fieldset>
```

Perhatikan di dalam `<fieldset>`, pola pembungkusnya beda: tiap pasangan radio/checkbox+label cukup diberi `<br>` di ujungnya (bukan dibungkus `<p>` masing-masing) — karena mereka memang secara visual ingin terlihat sebagai satu grup rapat di dalam kotak `<fieldset>`, bukan berjarak seperti field terpisah.

**👁️ Hasil di Browser** (perhatikan `<fieldset>` otomatis dapat garis kotak + `<legend>` "menempel" di garisnya — bawaan browser tanpa CSS):

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<fieldset>
<legend>Metode Pembayaran</legend>
<input type="radio" id="demo-cash" name="demo-pembayaran"><label for="demo-cash">Cash</label><br>
<input type="radio" id="demo-transfer" name="demo-pembayaran"><label for="demo-transfer">Transfer</label>
</fieldset>
<fieldset>
<legend>Topping Tambahan</legend>
<input type="checkbox" id="demo-gula-aren"><label for="demo-gula-aren">Gula Aren</label><br>
<input type="checkbox" id="demo-boba"><label for="demo-boba">Boba</label>
</fieldset>
</div>

Coba klik dua radio "Cash" dan "Transfer" bergantian — perhatikan cuma satu yang bisa aktif. Lalu coba klik dua checkbox "Gula Aren" dan "Boba" — perhatikan **keduanya** bisa aktif bersamaan.

**Perhatikan perbedaan `radio` vs `checkbox`:** semua `radio` dengan `name` yang **sama** ("pembayaran") jadi satu grup — pilih satu, otomatis yang lain ter-uncheck. `checkbox` tidak begitu — boleh dicentang banyak sekaligus, itu kenapa `name="topping[]"` dengan tanda `[]` (nanti di PHP W11, tanda ini bikin data terkirim sebagai array/daftar, bukan satu nilai saja).

## `<fieldset>` dan `<legend>`: Mengelompokkan Input Terkait

Kalau ada beberapa input yang secara logis satu kelompok (seperti radio/checkbox di atas), bungkus dengan `<fieldset>` + `<legend>` — ini bukan cuma bikin garis kotak visual (yang bisa dihilangkan pakai CSS nanti), tapi secara semantik memberitahu screen reader "ini satu kelompok pertanyaan terkait, judulnya X".

## `<select>` dan `<textarea>`

```html
<p>
  <label for="topik">Topik</label><br>
  <select id="topik" name="topik">
    <option value="">-- Pilih Topik --</option>
    <option value="tanya">Pertanyaan</option>
    <option value="saran">Saran</option>
    <option value="komplain">Komplain</option>
  </select>
</p>

<p>
  <label for="pesan">Pesan</label><br>
  <textarea id="pesan" name="pesan" rows="4" cols="40"></textarea>
</p>
```

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<label for="demo-topik">Topik</label><br>
<select id="demo-topik">
<option value="">-- Pilih Topik --</option>
<option value="tanya">Pertanyaan</option>
<option value="saran">Saran</option>
<option value="komplain">Komplain</option>
</select><br><br>
<label for="demo-pesan">Pesan</label><br>
<textarea id="demo-pesan" rows="4" cols="40"></textarea>
</div>

`<select>` untuk memilih 1 dari daftar opsi tetap (dropdown). `<textarea>` untuk teks bebas multi-baris (`rows` mengatur tinggi awal terlihat, pengguna tetap bisa mengetik lebih panjang — scroll akan muncul).

⚠️ **Kesalahan umum:** opsi pertama `<select>` langsung berupa pilihan sungguhan (misal langsung "Pertanyaan"), padahal sebaiknya ada opsi placeholder kosong dulu (`<option value="">-- Pilih Topik --</option>`) supaya pengguna tidak "kepilih" opsi tertentu secara tidak sengaja hanya karena belum sempat memilih.

## `<button>`: 3 Jenis Type

```html
<button type="submit">Kirim Form</button>
<button type="reset">Kosongkan Form</button>
<button type="button">Tombol Biasa (aksi via JS nanti)</button>
```

**👁️ Hasil di Browser** (tampilan default 3 tombol — perbedaan fungsinya tidak terlihat dari tampilan, hanya dari perilaku saat diklik di dalam form sungguhan):

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<button type="button">Kirim Form</button>
<button type="button">Kosongkan Form</button>
<button type="button">Tombol Biasa (aksi via JS nanti)</button>
</div>

Di dalam `<form>`, `type="submit"` adalah **default** kalau `type` tidak ditulis — jadi kalau kalian lupa menulis `type="button"` untuk tombol yang BUKAN untuk submit, tombol itu akan **tidak sengaja** submit form. Ini salah satu bug tersembunyi paling sering dialami pemula begitu mulai pakai JavaScript nanti (W07+) — biasakan **selalu** tulis `type` secara eksplisit mulai sekarang.

## Latihan Cepat (Project Personal)

**Coba sekarang** di `blog-pribadi.html`, tambahkan form komentar sederhana di bagian bawah:
```html
<section>
  <h2>Tinggalkan Komentar</h2>
  <form action="#" method="POST">
    <p>
      <label for="nama-komentar">Nama</label><br>
      <input type="text" id="nama-komentar" name="nama">
    </p>

    <p>
      <label for="komentar">Komentar</label><br>
      <textarea id="komentar" name="komentar" rows="3"></textarea>
    </p>

    <button type="submit">Kirim Komentar</button>
  </form>
</section>
```
Coba klik teks label "Nama" — pastikan fokus otomatis pindah ke input (bukti label terhubung dengan benar).

## Terapkan ke Project Kamu

**Coba sekarang** tambahkan section "Hubungi Kami" di `index.html` project UMKM kalian:
```html
<section>
  <h2>Hubungi Kami</h2>
  <form action="#" method="POST">
    <p>
      <label for="nama">Nama</label><br>
      <input type="text" id="nama" name="nama">
    </p>

    <p>
      <label for="email">Email</label><br>
      <input type="email" id="email" name="email">
    </p>

    <p>
      <label for="hp">No. HP</label><br>
      <input type="tel" id="hp" name="hp">
    </p>

    <fieldset>
      <legend>Topik Pesan</legend>
      <input type="radio" id="tanya" name="topik" value="tanya">
      <label for="tanya">Pertanyaan</label><br>

      <input type="radio" id="saran" name="topik" value="saran">
      <label for="saran">Saran</label><br>

      <input type="radio" id="komplain" name="topik" value="komplain">
      <label for="komplain">Komplain</label>
    </fieldset>

    <p>
      <label for="pesan">Pesan</label><br>
      <textarea id="pesan" name="pesan" rows="4"></textarea>
    </p>

    <p>
      <button type="submit">Kirim Pesan</button>
      <button type="reset">Kosongkan</button>
    </p>
  </form>
</section>
```

**👁️ Hasil di Browser** (tampilan asli, polos, tanpa CSS — inilah yang akan didandani mulai minggu depan):

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<p>
<label for="demo-nama-2">Nama</label><br>
<input type="text" id="demo-nama-2">
</p>
<p>
<label for="demo-email-2">Email</label><br>
<input type="email" id="demo-email-2">
</p>
<p>
<label for="demo-hp-2">No. HP</label><br>
<input type="tel" id="demo-hp-2">
</p>
<fieldset>
<legend>Topik Pesan</legend>
<input type="radio" id="demo-tanya" name="demo-topik-2"><label for="demo-tanya">Pertanyaan</label><br>
<input type="radio" id="demo-saran" name="demo-topik-2"><label for="demo-saran">Saran</label><br>
<input type="radio" id="demo-komplain" name="demo-topik-2"><label for="demo-komplain">Komplain</label>
</fieldset>
<p>
<label for="demo-pesan-2">Pesan</label><br>
<textarea id="demo-pesan-2" rows="4"></textarea>
</p>
<p>
<button type="button">Kirim Pesan</button>
<button type="button">Kosongkan</button>
</p>
</div>

### 🧩 Cek Pemahaman

**1. Kenapa `<label for="nama">` HARUS punya `for` yang cocok dengan `id` input-nya?**
- a) Supaya form terlihat lebih rapi
- b) Supaya screen reader membacakan label saat input fokus, dan mengklik label akan otomatis fokus ke input
- c) Itu cuma aturan opsional, tidak wajib
- d) Supaya validasi otomatis berjalan

**2. Kalau kalian lupa menulis `type="button"` secara eksplisit pada tombol yang BUKAN untuk submit di dalam `<form>`, apa yang terjadi?**
- a) Tombol otomatis nonaktif
- b) Tombol jadi `type="submit"` secara default, berpotensi tidak sengaja mengirim form
- c) Browser akan menampilkan error
- d) Tidak ada efek apapun

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — dua manfaat: screen reader membacakan label otomatis saat input fokus, dan mengklik teks label akan otomatis memindahkan fokus ke input (area klik jadi lebih besar).
2. **b)** — `type="submit"` adalah default di dalam `<form>` kalau `type` tidak ditulis eksplisit, jadi tombol itu bisa tidak sengaja submit form.

</details>

> 🎯 **Milestone 7:** Project UMKM kalian punya form kontak lengkap dengan minimal 4 jenis input berbeda (text, email, radio/checkbox dalam fieldset, textarea), semua label terhubung benar via `for`/`id`, dan tombol submit/reset ditulis eksplisit `type`-nya.

---

## ➡️ Lanjut ke Bagian 8

Form sudah berdiri strukturnya. Sekarang kita tambahkan validasi bawaan browser — supaya form menolak input kosong/salah format SEBELUM data sempat dikirim, tanpa perlu JavaScript sama sekali.

**[Lanjut ke Bagian 8: Validasi Form Bawaan Browser →](view.html?file=materi/week-02/materi-8.md)**

[← Kembali ke Bagian 6](view.html?file=materi/week-02/materi-6.md) | [Daftar Isi](view.html?file=materi/week-02/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 2, Bagian 7/11</i></p>
