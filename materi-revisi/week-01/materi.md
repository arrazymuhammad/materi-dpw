<!--
[week]
title: Introduction to Web Technology
description: Fondasi teknologi web, arsitektur client-server, HTTP, environment lokal, dan kickoff proyek semester.
-->

# 🚀 MINGGU 01: INTRODUCTION TO WEB TECHNOLOGY

**Mata Kuliah:** IFK1317 - Desain dan Pemrograman Web 1  
**Program Studi:** Teknologi Informasi  
**Institusi:** Politeknik Negeri Ketapang (POLITAP)  
**Minggu ke-1 dari 16 | Durasi: 6 jam (360 menit)**

---

📍 **Bagian 1 dari 11** — Minggu ini dibagi jadi 11 bagian yang saling terhubung. Ikuti urut dari Bagian 1, jangan loncat-loncat kayak lagi scroll TikTok!

**Daftar Isi Minggu 1:**

| Bagian | Isi | Durasi |
|--------|-----|--------|
| 1 (halaman ini) | Orientasi Kelas & Cara Belajar | 20 menit |
| 2 | Buktikan Web Itu Nyata Lewat DevTools | 30 menit |
| 3 | Kenali Jenis-Jenis Website | 30 menit |
| 4 | Bongkar Client-Server Lewat Analogi Restoran | 35 menit |
| 5 | Ngobrol dengan Server Pakai HTTP | 35 menit |
| 6 | Kode yang "Boleh Dilihat" vs "Rahasia" | 30 menit |
| 7 | Install & Nyalakan Laragon | 50 menit |
| 8 | Buktikan localhost vs file:// | 30 menit |
| 9 | Install & Setting VS Code + Emmet | 45 menit |
| 10 | Project Kickoff: Bangun Rumah Proyek Semester | 50 menit |
| 11 | Penutup: Ringkasan, Diskusi, Quiz, Tugas | 45 menit |

---

> [markdown]

## 📖 Cara Membaca Modul Ini

Modul ini **bukan** tipe materi yang mengharuskan kamu membaca teori selama dua jam sebelum menyentuh kode.

Kita akan belajar dengan pola:

**Dijelaskan → dicontohkan → kamu coba → lanjut.**

Anggap saja seperti sedang mengikuti sesi praktikum. Dosen menjelaskan konsepnya sebentar, menunjukkan contohnya, lalu kamu langsung mencobanya di laptop sendiri.

Jadi, siapkan:

* Modul ini di satu layar atau HP.
* Laptop/PC untuk praktik.
* Browser.
* VS Code.

Ikuti materi dari atas ke bawah dan **jangan buru-buru melewati bagian praktik**.

Setiap kali menemukan bagian **"Coba sekarang:"**, berhenti sejenak. Kerjakan instruksinya di komputer kamu. Setelah berhasil, baru lanjut ke bagian berikutnya.

> **Jangan cuma membaca kode. Jalankan, ubah, dan lihat apa yang terjadi.**

Karena mata kuliah ini sebagian besar berupa praktikum, teori di modul ini dibuat **secukupnya untuk memahami alasan di balik setiap langkah**.

Kita tidak akan menghabiskan banyak waktu menghafal teori.

Kita akan memahami **kenapa sesuatu bekerja**, lalu langsung membuktikannya lewat praktik.

---

## 🔥 Kenapa Minggu Pertama Ini Penting?

Mungkin muncul pertanyaan:

> *"Kalau ujung-ujungnya bikin website, kenapa harus belajar arsitektur dulu?"*

Karena menulis kode hanyalah salah satu bagian dari web development.

Kamu mungkin bisa mengikuti tutorial dan membuat sebuah halaman web berjalan. Tapi bagaimana kalau tiba-tiba muncul:

`404 Not Found`

atau:

`500 Internal Server Error`

Di situ pertanyaannya berubah:

**"Oke, yang rusak bagian mana?"**

Untuk menjawabnya, kamu perlu memahami apa yang sebenarnya terjadi ketika sebuah website diakses.

Bayangkan kamu sedang belajar menjadi **mekanik mobil**.

Kamu bisa saja langsung belajar mengganti ban atau mengganti oli. Tapi ketika mobil tiba-tiba mogok, kamu akan kesulitan mencari sumber masalah kalau belum memahami bagaimana bagian-bagian utama mobil saling bekerja.

Web development juga seperti itu.

Kamu memang bisa belajar dengan cara meniru kode dari tutorial. Dan sering kali cara itu berhasil.

**Sampai suatu hari error yang muncul tidak ada di tutorial.**

Di situlah pemahaman konsep mulai terasa penting.

Web developer yang baik bukan sekadar orang yang bisa menulis banyak kode. Yang lebih penting adalah kemampuan memahami **alur sebuah sistem**:

**request dikirim → server memproses → data diolah → response dikembalikan → browser menampilkannya.**

Semakin jauh kamu belajar, semakin sering kamu akan menemukan kode yang bukan kamu sendiri yang menulisnya.

Karena itu, kemampuan membaca dan memahami sistem sama pentingnya dengan kemampuan menulis kode.

Dan kemampuan tersebut tidak muncul karena hafal banyak sintaks.

**Fondasinya dimulai dari memahami konsep.**

---

## 🏗️ Minggu Ini Adalah Fondasinya

Materi minggu pertama akan menjadi dasar untuk berbagai hal yang akan kamu temui selama **16 minggu ke depan**.

Kalau konsep dasarnya sudah kamu pahami, materi berikutnya akan terasa jauh lebih masuk akal.

Sebaliknya, kalau fondasinya masih belum jelas, materi baru bisa terasa seperti menumpuk satu per satu:

> *"Kok makin lama makin banyak yang nggak ngerti, ya?"*

Jadi, tidak perlu terburu-buru mengejar halaman berikutnya.

**Pahami satu konsep → coba sendiri → pastikan berhasil → baru lanjut.**

Kita mulai dari fondasinya dulu.

Setelah itu, baru kita bangun semuanya sedikit demi sedikit.
