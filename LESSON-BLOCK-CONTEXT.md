# Konteks Translasi Materi ke Lesson Blocks

Dokumen ini adalah panduan untuk agent yang membaca materi `.md` dan menyiapkannya agar dapat ditulis manual menjadi lesson blocks di Mini-LMS.

## Prinsip utama

Materi harus dibaca dan dipahami manual. Jangan memasukkan satu file Markdown penuh sebagai satu block secara otomatis. Pecah materi berdasarkan fungsi pedagogisnya:

- Narasi dan format materi menjadi `markdown` atau `text`.
- Contoh kode menjadi `code`.
- Kode yang perlu dicoba dan diperiksa mahasiswa menjadi `interactive`.
- Pertanyaan evaluasi menjadi `quiz`.
- Tugas pengumpulan menjadi `assignment`.
- Catatan penting menjadi `callout`.
- Instruksi praktik sederhana menjadi `practice`.

Urutan block harus mengikuti alur materi asli. Jangan mengubah maksud, contoh, angka, jawaban, atau instruksi tanpa alasan editorial yang jelas.

## Metadata Week dan Lesson

Setiap week membutuhkan:

```text
[week]
title: Judul week
description: Ringkasan kemampuan dan topik utama yang dipelajari pada week ini.
```

Setiap lesson membutuhkan:

```text
[lesson]
title: Judul lesson yang sebenarnya
description: Ringkasan singkat tentang apa yang dipahami atau dilakukan mahasiswa.
```

Jangan memakai nama seperti `LANGKAH 10` sebagai nama lesson. Ambil judul topiknya, misalnya `Project Kickoff: Bangun Rumah Proyek Semester`. Nomor langkah boleh tetap ada di isi materi, tetapi tidak perlu menjadi bagian utama nama lesson.

## Jenis lesson block

### 1. Markdown

Gunakan untuk materi yang membutuhkan format asli Markdown:

- Heading dan subheading.
- Tabel.
- List bernomor atau bullet.
- Blockquote.
- Link.
- Kombinasi paragraf dengan format tebal/miring.
- Penjelasan yang kehilangan makna jika dijadikan plain text.

Tag editorial:

```md
> [markdown]
```

Markdown dirender di browser menggunakan Markdown renderer. Tabel jangan diubah menjadi paragraf biasa.

### 2. Text

Gunakan untuk narasi sederhana yang tidak membutuhkan tabel atau struktur Markdown kompleks:

- Penjelasan pendek.
- Intro lesson.
- Definisi sederhana.
- Instruksi atau kesimpulan singkat.

Tag editorial:

```md
> [text]
```

### 3. Code

Gunakan untuk contoh kode yang dibaca dan dipelajari mahasiswa, tetapi tidak perlu diedit atau divalidasi langsung.

Contoh:

````md
> [code]

```html
<h1>Halo dunia</h1>
```
````

Untuk block code, catat bahasa pemrogramannya secara eksplisit: `html`, `css`, `javascript`, `php`, `sql`, `bash`, atau bahasa lain yang sesuai.

Code block biasa hanya menampilkan source code. Jangan menandainya interactive hanya karena kodenya berjenis HTML.

### 4. Code dengan browser preview

Gunakan untuk contoh HTML yang ingin langsung dilihat hasilnya di browser, tetapi mahasiswa tidak perlu mengubah atau mengumpulkan kode tersebut.

Tag editorial:

```md
> [code][preview]
```

Aturan:

- Umumnya hanya digunakan untuk HTML.
- Source code tetap ditampilkan.
- Mahasiswa menekan tombol `Preview di browser`.
- Hasil muncul di modal popup dengan iframe sandbox.
- Jangan gunakan preview untuk kode server-side seperti PHP atau query database karena browser tidak menjalankan PHP secara langsung.

Contoh yang tepat: contoh `<p>`, `<strong>`, `<em>`, `<blockquote>`, tabel HTML, atau kombinasi HTML + inline CSS.

### 5. Interactive exercise

Gunakan jika mahasiswa harus menulis, mengubah, menjalankan, dan memeriksa kode sendiri.

Tag editorial:

```md
> [interactive]
```

Block interactive perlu memiliki informasi berikut saat nanti ditulis ke lesson block:

```text
instruction: Instruksi yang harus dikerjakan mahasiswa.
language: html atau bahasa yang didukung.
starter_code: Kode awal yang bisa diedit mahasiswa.
check_contains: Kriteria pemeriksaan sederhana, misalnya <h1>.
```

Interactive exercise memiliki:

- Editor kode.
- Tombol `Run`.
- Preview hasil kode.
- Tombol `Check`.
- Tombol `Reset`.
- Status lulus/gagal.
- Pengaruh terhadap syarat tombol Next lesson.

Gunakan `[code][interactive]` jika bagian tersebut adalah contoh kode yang sekaligus layak dijadikan latihan. Agent tetap perlu memutuskan apakah kode itu hanya preview atau benar-benar membutuhkan input mahasiswa.

### 6. Quiz

Gunakan untuk pertanyaan yang perlu dijawab dan dinilai oleh sistem.

Tag editorial:

```md
> [quiz]
```

Quiz dapat berisi:

- Pilihan ganda.
- Benar/salah.
- Essay/uraian.

Untuk pilihan ganda, pertahankan pilihan dan kunci jawaban dari materi. Untuk essay, pertahankan pertanyaan, poin, dan tambahkan rubric jika materi menyediakan kriteria penilaian.

Contoh:

```md
> [quiz]

### Cek Pemahaman

1. Apa fungsi utama HTML?
   - a) Mendefinisikan struktur konten web
   - b) Menyimpan data database
   - c) Menjalankan server

Jawaban: a
```

Jangan memasukkan quiz sebagai `markdown` biasa jika quiz memang harus dikerjakan dan menghasilkan nilai.

### 7. Assignment

Gunakan untuk tugas yang dikumpulkan mahasiswa dan dapat diberi nilai/feedback.

Tag editorial:

```md
> [assignment]
```

Assignment sebaiknya memiliki:

- Judul tugas.
- Instruksi lengkap.
- Output yang harus dikumpulkan.
- Format file atau jawaban.
- Deadline jika ada.
- Rubrik atau bobot jika tersedia.
- Status wajib/opsional jika disebutkan.

Bedakan assignment dengan practice. Practice hanya latihan di tempat; assignment menghasilkan submission.

### 8. Practice

Gunakan untuk instruksi praktik yang tidak memerlukan submission formal atau penilaian otomatis.

Tag editorial:

```md
> [practice]
```

Contoh: buka DevTools, amati tab Network, catat tiga temuan, lalu diskusikan di kelas.

### 9. Callout

Gunakan untuk informasi pendukung yang perlu menonjol:

- Tip.
- Peringatan.
- Kesalahan umum.
- Insight penting.
- Catatan keamanan.

Tag editorial:

```md
> [callout]
```

## Cara menandai materi `.md`

Tag diletakkan tepat di atas bagian yang akan diterjemahkan menjadi block terkait. Contoh:

````md
> [markdown]

## Apa itu HTML?

HTML adalah bahasa untuk memberi struktur pada konten web.

> [code]

```html
<h1>Judul halaman</h1>
```

> [code][preview]

```html
<p>Paragraf yang akan dilihat hasilnya di browser.</p>
```

> [interactive]

### Coba sekarang

Buat heading `<h1>` dengan nama kalian, lalu jalankan dan periksa hasilnya.

> [quiz]

### Cek Pemahaman

Apa fungsi utama HTML?

> [assignment]

### Tugas Mandiri

Buat satu halaman HTML dan kumpulkan screenshot hasilnya.
````

Jika satu bagian terlalu panjang dan memiliki beberapa fungsi, pecah menjadi beberapa block dengan tag terpisah. Jangan menaruh teori, kode, quiz, dan tugas dalam satu block besar.

## Pedoman memilih antara code preview dan interactive

Pilih `code + preview` jika:

- Tujuannya melihat hasil visual.
- Kode sudah disediakan penuh.
- Tidak ada jawaban yang perlu diperiksa.
- Mahasiswa tidak perlu mengubah kode untuk menyelesaikan aktivitas.

Pilih `interactive` jika:

- Mahasiswa harus mengetik atau mengubah kode.
- Ada instruksi yang harus diikuti.
- Ada kriteria yang bisa diperiksa.
- Aktivitas harus dianggap selesai sebelum Next terbuka.

Pilih `code` biasa jika:

- Kode hanya sebagai referensi.
- Kode server-side tidak bisa dijalankan di browser.
- Kode terlalu panjang atau hanya perlu dibaca.

## Activity mode dan aturan Next

Quiz, interactive exercise, dan assignment dapat memiliki `activity_mode`:

- `learning`: latihan untuk memahami materi; tidak mengunci Next.
- `required_pass`: mahasiswa wajib menyelesaikan dan mencapai nilai minimum/pass sebelum Next terbuka.
- `graded`: aktivitas menghasilkan nilai, tetapi tidak mengunci Next.
- `graded_required`: aktivitas menghasilkan nilai dan wajib mencapai pass score sebelum Next terbuka.

Jika mode tidak disebutkan pada materi lama, gunakan default `required_pass` agar perilaku existing tetap aman. Untuk quiz teori yang tujuannya belajar dari kesalahan, gunakan `learning` dan tampilkan jawaban serta penjelasannya setelah submit. Untuk checkpoint atau evaluasi, gunakan `required_pass` atau `graded_required`.

Contoh metadata block:

```text
type: quiz
activity_mode: required_pass
pass_score: 70
```

Jangan menjadikan seluruh quiz wajib pass secara otomatis. Tentukan berdasarkan tujuan pedagogis bagian tersebut.

## Essay dan penilaian AI

Essay dapat ditandai sebagai `question_type: essay` di dalam quiz. Essay harus memiliki rubric jika memungkinkan:

```text
question_type: essay
points: 10
rubric: Jelaskan konsep, alur, contoh, dan alasan teknis dengan tepat.
```

AI digunakan sebagai asisten penilai:

- AI memberi saran score, feedback, dan confidence berdasarkan pertanyaan, jawaban, rubric, dan nilai maksimum.
- Instructor tetap melakukan review dan dapat mengubah score/feedback.
- Jangan menulis API key, secret, atau data sensitif di materi.
- Jika agent membuat quiz essay, pertanyaan harus cukup spesifik untuk dinilai secara konsisten.

## Leaderboard dan gamification

XP dapat diberikan untuk penyelesaian lesson, quiz, dan interactive exercise. Leaderboard sebaiknya bersifat internal kelas, bukan publik.

Pedoman:

- Gunakan XP atau skor aktivitas, bukan membuka detail nilai pribadi mahasiswa.
- Tampilkan hanya anggota kelas yang sama.
- Sediakan nama/inisial yang aman dan pertimbangkan opt-out.
- Jangan membuat leaderboard menjadi satu-satunya representasi prestasi akademik.

## Output yang diharapkan dari agent

Saat diberi `LESSON-BLOCK-CONTEXT.md` dan satu atau beberapa file `materi.md`, agent harus menghasilkan anotasi atau lesson-block plan yang berisi:

1. Description week.
2. Description setiap lesson.
3. Urutan block berdasarkan alur materi.
4. Tag block yang tepat.
5. Bahasa pemrograman untuk setiap code block.
6. Penanda preview atau interactive jika relevan.
7. Quiz beserta tipe pertanyaan, pilihan, kunci, poin, dan rubric essay.
8. Assignment beserta instruksi, output, deadline, dan rubric jika tersedia.

Agent tidak boleh memasukkan seluruh file `.md` sebagai satu block, tidak boleh mengubah contoh kode menjadi narasi, dan tidak boleh mengarang quiz/assignment yang tidak didukung isi materi.

## Gambar dan image block

Gambar yang berdiri sendiri dan memiliki fungsi pedagogis dapat ditulis sebagai `image` block.

Tag editorial:

```md
> [image]
```

Data yang perlu disiapkan:

```text
src: path atau URL gambar
alt: deskripsi singkat untuk aksesibilitas
caption: keterangan gambar jika diperlukan
```

Aturan gambar:

- Selalu tulis `alt` yang menjelaskan isi/fungsi gambar.
- Gunakan `caption` jika gambar perlu diberi konteks, sumber, atau nomor ilustrasi.
- Jangan membuat placeholder gambar baru jika materi tidak menyediakan gambar.
- Jika gambar hanya dekoratif, pertimbangkan untuk tidak dijadikan block.
- Jika gambar adalah screenshot langkah praktik, pertahankan urutannya dekat dengan instruksi terkait.
- Jika gambar berada di dalam paragraf Markdown dan merupakan bagian dari narasi/tabel, boleh tetap `[markdown]`; gunakan `[image]` jika gambar perlu menjadi block visual tersendiri.
- Jangan menebak URL asset. Tandai sumber/path yang perlu disiapkan instructor.

## Link navigasi dari source materi

Saat mentranslasi materi ke lesson blocks, hapus link navigasi internal dari source `.md`. Yang dimaksud antara lain:

- Link `view.html?file=...`.
- Link ke `materi/week-.../materi-...md`.
- Link `Daftar Isi`.
- Link `← Bagian sebelumnya`.
- Link `Lanjut ke Bagian berikutnya`.
- Link ke `index.html` yang hanya dipakai oleh portal materi lama.

Link tersebut adalah navigasi dokumen sumber, bukan bagian dari isi pembelajaran. Jangan memasukkannya ke block Markdown atau Text.

Link eksternal yang memang menjadi referensi pembelajaran, seperti MDN atau dokumentasi resmi, boleh dipertahankan sebagai link materi. Bedakan link referensi dengan link navigasi internal sebelum menghapusnya.

## Checklist sebelum menyelesaikan anotasi

- [ ] Week memiliki title dan description.
- [ ] Setiap lesson memiliki title dan description.
- [ ] Urutan lesson mengikuti materi asli.
- [ ] Tabel tetap ditandai `[markdown]`.
- [ ] Contoh kode ditandai `[code]` dengan bahasa yang benar.
- [ ] HTML yang layak dilihat hasilnya ditandai `[code][preview]`.
- [ ] Latihan coding yang harus dikerjakan mahasiswa ditandai `[interactive]`.
- [ ] Pertanyaan yang menghasilkan nilai ditandai `[quiz]`.
- [ ] Tugas yang menghasilkan submission ditandai `[assignment]`.
- [ ] Praktik tanpa submission ditandai `[practice]`.
- [ ] Catatan penting ditandai `[callout]`.
- [ ] Tidak ada satu Markdown block raksasa yang menampung seluruh lesson.
- [ ] Isi materi asli tidak hilang ketika dipecah menjadi blocks.

## Catatan penting, tambahan dari user

Mungkin saja file .md yang diberikan telah diberi tag oleh agent sebelumnya. dan bisa saja tag tersebut salah. jadi jangan jadikan patokan tag tersebut. buat ulang saja keseluruhan sesuai dengan kontrak yang ada
