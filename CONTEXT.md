# Context Repo Materi Desain dan Pemrograman Web

## Tujuan repo

Repo ini berisi source materi kuliah dalam format Markdown (`materi.md` atau file per minggu/lesson). Agent harus membaca file ini bersama `LESSON-BLOCK-CONTEXT.md` sebelum mengubah materi.

Ada dua pekerjaan utama:

1. Merevisi penyampaian materi agar lebih dekat dengan Gen-Z: hangat, jelas, aktif, dan tidak membosankan, tanpa mengorbankan akurasi teknis.
2. Mentransformasi Markdown ke JSON lesson blocks secara manual-semantik agar hasilnya mudah diimpor ke Mini-LMS.

## Aturan wajib

- Baca materi secara utuh dan pahami konteksnya. Jangan memakai parser buta atau regex sebagai pengganti pembacaan manual.
- Jangan menghapus fakta, langkah praktik, contoh kode, tabel, quiz, tugas, rubrik, atau jawaban yang sudah ada.
- Jangan memasukkan satu file Markdown utuh sebagai satu block JSON. Pecah berdasarkan fungsi pedagogisnya.
- Jangan membuat quiz atau assignment baru tanpa dasar dari materi. Wording boleh diperjelas dan struktur boleh dirapikan.
- Pertahankan urutan belajar dan gunakan judul topik yang sebenarnya. Jangan menjadikan `LANGKAH 10` sebagai nama lesson utama.
- Link navigasi internal seperti `view.html?file=...`, Daftar Isi, `prev/next`, `index.html`, dan link antar-file materi harus dihapus dari konten lesson. Link referensi eksternal yang relevan, seperti dokumentasi MDN, boleh dipertahankan.
- Pertahankan gambar yang punya fungsi belajar. Tandai dengan `[image]` dan lengkapi `src`, `alt`, serta `caption`; jangan mengarang asset yang tidak ada.
- Kode harus dipertahankan apa adanya kecuali memang ada kesalahan yang perlu diperbaiki; jelaskan kode di sekitarnya.
- Simpan paragraf dan Markdown dengan line break yang benar. Jangan menghasilkan teks satu baris panjang.
- Di JSON, isi string multiline harus tetap terbaca saat diimpor. Jangan menyimpan backslash literal `\\n` sebagai isi tampilan.
- Jangan mengubah source secara diam-diam. Pisahkan hasil revisi dan hasil JSON jika workflow repo mengharuskannya.

## Gaya revisi Gen-Z

- Gunakan Bahasa Indonesia natural dan konsisten; pilih “kamu” atau “kalian” sesuai target kelas.
- Buat paragraf pendek, heading jelas, dan ritme visual yang enak dibaca.
- Buka bagian penting dengan hook: pertanyaan, masalah nyata, atau situasi yang familiar.
- Jelaskan jargon saat pertama kali muncul. Analogi boleh dipakai, tetapi jangan berlebihan.
- Gunakan penanda aksi seperti “Coba sekarang”, “Checkpoint”, “Kenapa ini penting”, dan “Kesalahan umum”.
- Hindari slang yang dipaksakan, emoji berlebihan, clickbait, nada kekanak-kanakan, dan kalimat motivasi kosong.
- Tetap akademis secukupnya: materi harus terasa relevan dan santai, tetapi instruksi, istilah, kode, dan konsep tidak boleh menjadi ambigu.
- Setelah teori singkat, arahkan mahasiswa ke contoh atau praktik konkret.

## Workflow per file

1. Baca overview week dan semua file lesson terkait sampai selesai.
2. Tentukan judul serta description week dan setiap lesson berdasarkan isi sebenarnya.
3. Revisi narasi secara manual: rapikan struktur, pecah paragraf yang terlalu padat, pertahankan makna dan contoh.
4. Tambahkan tag editorial di atas bagian yang akan menjadi block:
   `[markdown]`, `[text]`, `[image]`, `[code]`, `[code][preview]`, `[interactive]`, `[practice]`, `[callout]`, `[quiz]`, atau `[assignment]`.
5. Susun JSON berdasarkan tag dan makna bagian, bukan berdasarkan jumlah heading semata.
6. Validasi sintaks JSON dan cek manual bahwa tidak ada kode, tabel, gambar, quiz, atau tugas yang hilang.

Detail tipe block, aturan activity mode, interactive exercise, essay, gambar, dan penghapusan link ada di `LESSON-BLOCK-CONTEXT.md`.

## Kontrak JSON minimum

Gunakan satu file JSON per week (atau skema yang disepakati project) dengan bentuk umum berikut:

```json
{
  "week_number": 1,
  "week_title": "...",
  "week_description": "...",
  "lessons": [
    {
      "position": 1,
      "title": "...",
      "description": "...",
      "blocks": [
        {"position": 1, "type": "markdown", "data": {"markdown": "..."}},
        {"position": 2, "type": "image", "data": {"src": "...", "alt": "...", "caption": "..."}},
        {"position": 3, "type": "code", "data": {"language": "html", "code": "...", "runnable": false}},
        {"position": 4, "type": "interactive", "data": {"instruction": "...", "language": "html", "starter_code": "...", "check_contains": "...", "activity_mode": "required_pass"}},
        {"position": 5, "type": "quiz", "data": {"title": "...", "instructions": "...", "activity_mode": "learning", "pass_score": 70, "questions": []}}
      ]
    }
  ]
}
```

Untuk quiz pilihan ganda, gunakan `question_type`, `prompt`, `points`, `explanation`, dan `options` dengan `key`, `label`, serta `is_correct`. Untuk essay, gunakan `question_type: "essay"`, prompt, points, dan rubric. Untuk assignment, sertakan title, instructions, max_score, deadline jika ada, is_required, dan rubric.

## Kontrak JSON yang benar-benar dipakai importer

JSON ini bukan sekadar dokumentasi. Importer aplikasi membaca file dengan pola `week-01.lesson-blocks.json` sampai `week-10.lesson-blocks.json` dari `.materi/materi-json/`.

Field week:

- `week_number`: integer urut mulai 1.
- `week_title`: nama week yang jelas, bukan hanya `Week 1` jika materi punya topik spesifik.
- `week_description`: ringkasan tujuan dan cakupan week.
- `lessons`: array berurutan.

Field lesson:

- `position`: integer unik dalam week, mulai 1.
- `title`: nama lesson sebenarnya. Jangan memakai nama teknis seperti `LANGKAH 10` jika ada judul topiknya.
- `slug`: opsional, lowercase kebab-case dan unik dalam week. Jika tidak ada, importer membuatnya dari title.
- `description`: tujuan/ringkasan lesson.
- `blocks`: array berurutan.

Field block yang wajib:

- `position`: integer unik dalam lesson, mulai 1.
- `type`: salah satu `text`, `markdown`, `image`, `code`, `callout`, `practice`, `interactive`, `quiz`, atau `assignment`.
- `data`: object sesuai tipe block. Jangan memasukkan field database seperti `id`, `lesson_id`, `quiz_id`, atau `assignment_id` untuk record baru.

### Data setiap tipe block

`text` untuk narasi plain text:

```json
{"position": 1, "type": "text", "data": {"body": "Paragraf pendek yang sudah dirapikan."}}
```

`markdown` untuk konten yang memang membutuhkan heading, tabel, list, quote, inline code, link, atau format Markdown. Simpan sebagai Markdown, bukan HTML yang sudah dirender:

```json
{"position": 2, "type": "markdown", "data": {"markdown": "## Subjudul\n\n| Elemen | Fungsi |\n|---|---|\n| `<p>` | Paragraf |"}}
```

`image` untuk gambar berdiri sendiri:

```json
{"position": 3, "type": "image", "data": {"src": "/images/devtools.png", "alt": "Panel Network pada DevTools", "caption": "Contoh request saat halaman dibuka."}}
```

`code` untuk source code yang hanya dibaca. `runnable: true` hanya untuk HTML yang aman dipreview di browser modal; jangan menandai PHP sebagai runnable karena PHP belum punya sandbox runner:

```json
{"position": 4, "type": "code", "data": {"language": "html", "code": "<h1>Halo</h1>", "runnable": true}}
```

Untuk CSS, JavaScript, PHP, SQL, dan bahasa lain yang hanya contoh, gunakan `runnable: false` atau hilangkan field tersebut.

`callout` untuk catatan, warning, tip, atau konsep penting. Gunakan `body` dan `variant` seperti `info`, `tip`, `warning`, atau `danger` bila variant tersedia di materi:

```json
{"position": 5, "type": "callout", "data": {"variant": "warning", "title": "Kesalahan umum", "body": "Jangan memakai heading hanya untuk membuat teks menjadi besar."}}
```

`practice` untuk instruksi praktik yang dikerjakan mahasiswa tetapi tidak memiliki checker otomatis:

```json
{"position": 6, "type": "practice", "data": {"instruction": "Buka DevTools, cari satu elemen semantik yang tidak tepat, lalu tulis alasanmu."}}
```

`interactive` hanya untuk kode yang dapat diedit, dijalankan, dan diperiksa. Untuk MVP web, gunakan HTML/CSS/JavaScript di browser; jangan mengklaim PHP dapat dieksekusi:

```json
{"position": 7, "type": "interactive", "data": {"instruction": "Tambahkan satu heading utama.", "language": "html", "starter_code": "<p>Halo</p>", "check_contains": "<h1>", "activity_mode": "required_pass", "pass_score": 100}}
```

`check_contains` adalah checker sederhana berbasis isi/output. Jangan menggunakannya untuk klaim penilaian kompleks; tulis batasannya di catatan output.

`quiz` adalah block yang menunjuk ke quiz baru. Dalam file sumber, isi quiz diletakkan di dalam `data`; importer membuat record quiz, question, dan option lalu mengganti data block menjadi `quiz_id`:

```json
{
  "position": 8,
  "type": "quiz",
  "data": {
    "title": "Cek Pemahaman",
    "instructions": "Pilih jawaban yang paling tepat.",
    "activity_mode": "learning",
    "pass_score": 70,
    "questions": [
      {
        "position": 1,
        "question_type": "choice",
        "prompt": "Apa fungsi browser?",
        "points": 1,
        "explanation": "Browser meminta dan menampilkan resource web.",
        "options": [
          {"key": "a", "label": "Menampilkan dan berinteraksi dengan web", "is_correct": true},
          {"key": "b", "label": "Menyimpan password server", "is_correct": false}
        ]
      },
      {
        "position": 2,
        "question_type": "essay",
        "prompt": "Jelaskan perbedaan client-side dan server-side programming.",
        "points": 10,
        "rubric": "Jawaban menyebut lokasi eksekusi, alur request/response, dan minimal satu contoh bahasa."
      }
    ]
  }
}
```

Question `choice` wajib punya minimal dua option dan tepat/masuk akal menandai `is_correct`. Question `essay` tidak punya options; isi `rubric` harus menjelaskan indikator penilaian. `explanation` dipakai sebagai feedback belajar pada quiz pilihan ganda. AI hanya memberi saran nilai dan feedback kepada instructor; JSON tidak boleh menjanjikan nilai otomatis tanpa rubric dan human review.

`assignment` juga dibuat dari data source lalu importer membuat record assignment dan menyimpan `assignment_id` di block. Gunakan field berikut:

```json
{"position": 9, "type": "assignment", "data": {"title": "Tugas DevTools", "instructions": "Kumpulkan screenshot dan penjelasan.", "max_score": 100, "deadline": null, "submission_limit": 1, "allowed_file_types": ["pdf", "png", "jpg"], "is_bonus": false, "required": true, "rubric": "Ketepatan analisis 60%; bukti screenshot 40%."}}
```

Catatan penting: importer memakai key `required` pada JSON untuk mengisi database `is_required`. `deadline` harus ISO datetime jika ada. Jangan membuat deadline fiktif jika materi tidak menyebutkannya.

## Mapping tag Markdown ke JSON

Tag editorial adalah instruksi untuk agent, bukan isi yang boleh tampil di lesson. Hapus tag setelah mapping selesai:

| Tag | JSON block | Kapan digunakan |
|---|---|---|
| `[text]` | `text` | Narasi sederhana tanpa format penting |
| `[markdown]` | `markdown` | Heading, tabel, list, quote, atau format Markdown yang harus dipertahankan |
| `[image]` | `image` | Gambar pedagogis standalone |
| `[code]` | `code` + `runnable:false` | Contoh source yang dibaca |
| `[code][preview]` | `code` + `runnable:true` | HTML aman yang hasilnya ingin dilihat di browser |
| `[interactive]` | `interactive` | Kode editable dengan instruksi dan checker |
| `[callout]` | `callout` | Tip, warning, definisi, atau perhatian khusus |
| `[practice]` | `practice` | Praktik manual tanpa checker otomatis |
| `[quiz]` | `quiz` | Pilihan ganda dan/atau essay yang dinilai |
| `[assignment]` | `assignment` | Tugas yang dikumpulkan dan memiliki nilai |

Satu bagian boleh berisi beberapa block jika memang memiliki fungsi berbeda. Contoh: penjelasan menjadi `markdown`, contoh HTML menjadi `code[preview]`, lalu instruksi modifikasi menjadi `interactive`; jangan memaksa semuanya masuk ke Markdown.

## Normalisasi dan validasi sebelum import

- Parse dengan `JSON_THROW_ON_ERROR` atau validator setara; JSON harus valid, bukan pseudo-JSON.
- Pastikan semua `position` integer, berurutan, dan tidak duplikat di level week/lesson/block/question.
- Pastikan semua lesson punya title, description, dan blocks; semua block punya type dan data object.
- Pastikan semua quiz memiliki questions; choice memiliki options; essay memiliki rubric jika materi menyediakan kriteria.
- Pastikan semua assignment memiliki title, instructions, max_score, dan `required` yang eksplisit.
- Pertahankan newline asli dalam nilai Markdown/code. JSON secara sintaks boleh meng-escape newline, tetapi setelah decode harus menjadi newline nyata; jangan sampai tampilan memuat karakter literal `\\n`.
- Jangan mengubah `<`, `>`, tabel, backtick, quote, atau indentation code secara ceroboh.
- Setelah decode, bandingkan manual dengan source: jumlah lesson, judul, contoh kode, tabel, gambar, quiz, essay, assignment, dan instruksi praktik harus terwakili.
- Laporkan bagian yang tidak bisa dipetakan, jangan diam-diam membuangnya.

## Batas fitur yang harus dipahami agent

- Course adalah template milik instructor; JSON materi tidak membuat semester, class, enrollment, atau leaderboard.
- Class dibuat terpisah oleh instructor dan student melakukan enrollment sendiri. Progress, XP, quiz attempt, assignment submission, dan leaderboard terikat pada class/student di aplikasi, bukan ditulis di JSON materi.
- URL lesson mengikuti class; JSON cukup menyimpan week, lesson, slug, description, dan blocks.
- Instructor dapat mengedit block secara visual dan autosave; hasil JSON hanya format import awal.
- Code HTML dengan preview memakai iframe sandbox di browser/modal. Interactive memakai editor + Run/Check. PHP runner server-side belum tersedia dan harus tetap ditandai non-runnable.
- Assignment memiliki submission, deadline, allowed file types, nilai maksimum, rubric, dan status required. Quiz dapat memiliki score, attempt, explanation, essay, dan AI grading suggestion; keputusan akhir tetap instructor.
- Gambar belum berarti upload otomatis. `src` harus menunjuk asset/path yang benar atau dilaporkan sebagai asset yang perlu disiapkan.

## Activity mode

- `learning`: latihan formatif; tampilkan pembahasan, tidak mengunci Next.
- `required_pass`: mahasiswa harus mencapai `pass_score` agar dapat lanjut.
- `graded`: menghasilkan nilai, tetapi tidak mengunci Next.
- `graded_required`: menghasilkan nilai dan wajib lulus untuk lanjut.

Gunakan `required_pass` untuk interactive exercise atau quiz yang secara eksplisit diwajibkan materi. Quiz pemahaman biasa sebaiknya `learning` agar feedback jawaban benar dapat menjadi bagian dari belajar.

## Output yang diharapkan

Untuk setiap week, agent menghasilkan:

- Markdown yang sudah direvisi dan tetap rapi dibaca manusia.
- JSON lesson blocks yang valid dan siap dipetakan ke database.
- Ringkasan singkat jumlah lesson, block per tipe, quiz, assignment, interactive exercise, dan gambar.
- Catatan jika ada bagian ambigu, asset gambar hilang, atau keputusan editorial yang perlu ditinjau manusia.

## Definition of done

Pekerjaan dianggap selesai jika source Markdown tetap utuh secara makna, gaya bahasanya lebih engaging, setiap bagian sudah punya tipe block yang tepat, JSON lolos validasi, line break dan tabel tidak rusak, link navigasi internal sudah dibuang, serta tidak ada content loss saat membandingkan Markdown dengan JSON.
