# PPT SLIDES: WEEK 15 - FINAL PROJECT REFINEMENT

---

## SLIDE 1: COVER
# FINAL PROJECT REFINEMENT & TESTING
## Pertemuan 15: Finalisasi Sebelum UAS

---

## SLIDE 2: AGENDA
1. **Testing Checklist** — Backend & Frontend
2. **Bug Fixing** — Error umum & solusi
3. **Code Cleanup** — Folder, komentar, file tak terpakai
4. **Dokumentasi** — README.md
5. **Presentasi UAS** — Persiapan slide & demo

---

## SLIDE 3: TESTING CHECKLIST
**Backend:**
- [ ] Login benar → masuk
- [ ] Login salah → error
- [ ] Logout → session hilang
- [ ] CRUD berfungsi
- [ ] Validasi jalan
- [ ] SQL Injection gagal

**Frontend:**
- [ ] Responsif HP & laptop
- [ ] Tabel overflow-x-auto
- [ ] Navbar konsisten
- [ ] Warna konsisten

---

## SLIDE 4: BUG FIXING UMUM
| Error | Penyebab | Solusi |
|-------|----------|--------|
| Headers already sent | Ada output sebelum session_start() | Hapus spasi/echo sebelum `<?php` |
| Undefined variable | Variabel tidak didefinisikan | `$var ?? ''` |
| 404 link | Nama file salah | Cek href & nama file |

---

## SLIDE 5: PERSIAPAN UAS
**Slide (min 8):**
1. Cover + Tim
2. Latar Belakang
3. Target Pengguna
4. Sitemap
5. Teknologi
6. Demo (screenshot)
7. Tantangan
8. Kesimpulan

**Skrip Demo:** Latihan 5x sebelum tampil!
