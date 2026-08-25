<!--
[lesson]
title: Install dan Setting VS Code plus Emmet
description: Menyiapkan editor, format-on-save, Emmet, Live Server, DevTools, dan workflow dasar untuk menulis halaman web.
-->

> [markdown]

📍 **Bagian 9 dari 11** — Minggu 1: Web Fundamentals & Dev Environment
[← Bagian 8](view.html?file=materi/week-01/materi-8.md) | [Daftar Isi](view.html?file=materi/week-01/materi.md)

---

# LANGKAH 9 — INSTALL & SETTING VS CODE + EMMET (45 menit)

## Install VS Code dan Ekstensi Wajib

VS Code (Visual Studio Code) adalah text editor gratis buatan Microsoft, saat ini menjadi editor paling populer di dunia untuk web development — bukan cuma karena gratis, tapi karena ekosistem ekstensinya sangat luas dan performanya ringan dibanding IDE yang lebih berat.

> [interactive]

**Coba sekarang:**

1. Download dari `https://code.visualstudio.com/`, install dengan opsi default.
2. Buka VS Code → klik ikon **Extensions** di sidebar kiri (atau `Ctrl+Shift+X`).
3. Cari dan install 4 ekstensi berikut satu per satu:
   - **Live Server** (Ritwick Dey) — auto-reload browser tiap file disimpan
   - **Prettier** (Charles Chang / Prettier) — auto-format kode HTML/CSS/JS
   - **Auto Rename Tag** (Jun Han) — rename tag pembuka otomatis rename tag penutup
   - **Path Intellisense** — autocomplete path file saat menulis `src`/`href`

![Screenshot panel Extensions VS Code menampilkan keempat ekstensi wajib sudah terinstal](placeholder-vscode-extensions.png)

## Konfigurasi Format-on-Save

**Coba sekarang:**

1. Buka Settings (`Ctrl+,`)
2. Cari "format on save" → centang
3. Cari "default formatter" → pilih **Prettier**
4. Buka Command Palette (`Ctrl+Shift+P`) → ketik "Open User Settings JSON" → tambahkan:
> [code]

```json
{
  "editor.formatOnSave": true,
  "editor.defaultFormatter": "esbenp.prettier-vscode",
  "html.format.wrapLineLength": 120
}
```

Sekarang setiap kamu `Ctrl+S`, kode otomatis rapi — tidak perlu manual atur indentasi lagi sepanjang semester. Ini terlihat sepele, tapi kebiasaan kode rapi sejak awal akan sangat membantu saat kalian nanti membaca ulang kode sendiri di minggu ke-10, atau saat dosen/teman membaca kode kalian untuk membantu debug.

## Kenalan dengan Emmet (Sihir Cepat Nulis HTML)

Emmet sudah **built-in** di VS Code, tidak perlu install apapun. Emmet mengubah singkatan jadi struktur HTML lengkap dalam satu tekan `Tab`. Bayangkan kalau tanpa Emmet, membuat tabel 3 kolom 3 baris berarti mengetik manual `<table><thead><tr><th></th>...` puluhan karakter — dengan Emmet cukup satu baris singkatan.

| Shortcut | Hasil setelah `Tab` |
|----------|----------------------|
| `!` | Dokumen HTML5 lengkap (skeleton) |
| `h1` | `<h1></h1>` |
| `.container` | `<div class="container"></div>` |
| `#header` | `<div id="header"></div>` |
| `ul>li*3` | `<ul><li></li><li></li><li></li></ul>` |
| `nav>ul>li*5>a` | Struktur navbar lengkap! |
| `.card>h3+p+button` | Skeleton kartu (card) lengkap |
| `input:text` | `<input type="text">` |
| `input:email` | `<input type="email">` |
| `p{Teks contoh}` | `<p>Teks contoh</p>` (isi teks langsung) |
| `.item$*3` | `<div class="item1"></div><div class="item2"></div><div class="item3"></div>` (angka otomatis increment) |
| `img[src alt]` | `<img src="" alt="">` (atribut langsung disiapkan) |

**Coba sekarang:**

1. Buat file `D:\laragon\www\dpw\emmet-demo.html`.
2. Ketik `!` lalu tekan `Tab` — lihat skeleton HTML5 lengkap muncul otomatis.
3. Di dalam `<body>`, ketik `.container>h1+p` lalu `Tab` — perhatikan struktur bersarang (nested) langsung jadi.
4. Ketik `ul>li.item*5` lalu `Tab` — lihat 5 list item langsung muncul.
5. Ketik `table>thead>tr>th*3+tbody>tr>td*3` lalu `Tab` — struktur tabel lengkap dalam sekali ketik.
6. Ketik `.card$*3` lalu `Tab` — lihat 3 div dengan class `card1`, `card2`, `card3` otomatis muncul.
7. Ketik `p{Ini paragraf pertama}` lalu `Tab` — lihat teks langsung terisi di dalam tag.

> 💡 Emmet akan terasa "biasa saja" hari ini, tapi begitu kalian membangun halaman sungguhan mulai minggu 2, kecepatannya akan sangat terasa — developer profesional bisa membangun struktur HTML kompleks dalam hitungan detik berkat Emmet.

## Alur Kerja dengan Live Server

**Coba sekarang:**

1. Klik kanan file HTML apapun di VS Code → **Open with Live Server**.
2. Browser terbuka otomatis, biasanya di `http://127.0.0.1:5500`.
3. Edit kode di VS Code, simpan (`Ctrl+S`) → browser **auto-reload** sendiri, tidak perlu refresh manual!
4. **Jangan pakai double-click file** dari File Explorer — selalu pakai Live Server untuk latihan cepat.
5. **Catatan penting:** Live Server bagus untuk latihan HTML/CSS murni tanpa PHP. Begitu proyek butuh PHP (mulai minggu 11), kita **wajib** pindah ke `http://localhost/` lewat Laragon, karena Live Server tidak bisa menjalankan PHP sama sekali (ingat lagi Bagian 8 — sama persis alasannya dengan kenapa `file:///` tidak bisa menjalankan PHP: Live Server juga tidak melibatkan Apache/PHP interpreter).

## Praktik Gabungan: Bangun Halaman Pertamamu

**Coba sekarang**, gabungkan semua yang baru dipelajari (Emmet + Live Server + DevTools):

1. Buat `D:\laragon\www\dpw\hello-politap.html`.
2. Ketik `!` → `Tab` untuk skeleton.
3. Ubah `<title>` jadi "Hello POLITAP".
4. Di `<body>`, pakai Emmet untuk bikin:
   - `h1` berisi "Selamat Datang di POLITAP"
   - `p` berisi nama lengkap, NIM, dan prodimu
   - `a` berisi tautan ke `politap.ac.id`
   - `img` (boleh pakai gambar apa saja dari internet atau placeholder)
5. Buka lewat **Live Server**, cek tampilannya.
6. Buka DevTools (`F12`) → tab **Elements** → cek struktur HTML yang barusan kamu buat, klik elemen `h1`-nya, coba ubah warnanya lewat panel Styles (ingat: ini cuma sementara).
7. Ubah teks di `<p>` lewat VS Code (bukan lewat DevTools), simpan — perhatikan Live Server otomatis me-refresh browser tanpa kamu sentuh apapun di browser.

## Keyboard Shortcut yang Wajib Dihafal

| Shortcut | Fungsi |
|----------|--------|
| `Ctrl+S` | Simpan file |
| `Ctrl+Z` / `Ctrl+Shift+Z` | Undo / Redo |
| `Ctrl+D` | Select kata yang sama (multi-cursor) |
| `Alt+Shift+Down` | Copy baris ke bawah |
| `Ctrl+/` | Toggle komentar |
| `Ctrl+Shift+F` | Cari di semua file |
| `Ctrl+Shift+P` | Command Palette |
| `Ctrl+P` | Quick Open (buka file berdasarkan nama, tanpa klik-klik di sidebar) |
| `` Ctrl+` `` | Buka/tutup Terminal terintegrasi |
| `F12` | Buka DevTools browser |
| `Ctrl+Shift+I` | Inspect element |

**Coba sekarang:** praktikkan `Ctrl+P` di VS Code — ketik sebagian nama file (`hello`), lihat file `hello-politap.html` muncul di daftar pencarian, tekan Enter untuk membukanya. Jauh lebih cepat daripada klak-klik di sidebar folder, terutama nanti kalau proyek kalian sudah punya puluhan file.

> [quiz]

### 🧩 Cek Pemahaman

**1. Shortcut Emmet yang menghasilkan skeleton HTML5 lengkap hanya dengan satu karakter + Tab adalah...**
- a) `html`
- b) `!`
- c) `#`
- d) `.container`

**2. Mulai minggu keberapa kalian WAJIB pindah dari Live Server ke `http://localhost/` lewat Laragon?**
- a) Minggu 2, saat mulai HTML
- b) Minggu 7, saat mulai JavaScript
- c) Minggu 11, saat mulai PHP
- d) Tidak pernah wajib, Live Server bisa dipakai terus

<details>
<summary>Lihat Jawaban</summary>

1. **b) `!`** lalu `Tab`.
2. **c) Minggu 11** (saat mulai pakai PHP) — karena Live Server tidak melibatkan Apache/PHP interpreter sama sekali, sama seperti `file:///` tidak bisa menjalankan PHP (ingat Bagian 8).

</details>

## Troubleshooting VS Code & Live Server

| Masalah | Penyebab | Solusi |
|---------|----------|--------|
| Live Server tidak muncul di klik kanan | Ekstensi belum terinstal/belum di-reload | Install ulang ekstensi Live Server, restart VS Code |
| Format on Save tidak jalan | Prettier belum jadi default formatter | Cek lagi Settings → default formatter harus "Prettier" |
| Emmet tidak bekerja (ketik `!` tidak muncul apa-apa) | File belum disimpan dengan ekstensi `.html` | Simpan dulu file dengan nama berakhiran `.html`, Emmet baru aktif |
| Port 5500 (Live Server) bentrok | Ada Live Server lain masih berjalan | Klik "Port: 5500" di status bar bawah VS Code → Stop, lalu buka lagi |

> 🎯 **Milestone 8:** Kamu sudah punya editor yang terkonfigurasi rapi, tahu 12 shortcut Emmet paling sering dipakai, dan sudah bisa bikin halaman HTML pertama (walau sederhana) lewat Live Server. Alat-alat inilah yang akan kalian pakai setiap minggu sampai akhir semester.

---

## ➡️ Lanjut ke Bagian 10

Semua alat sudah siap: DevTools, Laragon, VS Code + Emmet. Sekarang saatnya bagian paling penting hari ini — memulai proyek semester kalian yang sesungguhnya.

**[Lanjut ke Bagian 10: Project Kickoff — Bangun Rumah Proyek Semester →](view.html?file=materi/week-01/materi-10.md)**

[← Kembali ke Bagian 8](view.html?file=materi/week-01/materi-8.md) | [Daftar Isi](view.html?file=materi/week-01/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 1, Bagian 9/11</i></p>
