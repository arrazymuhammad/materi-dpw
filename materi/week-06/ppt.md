# PPT SLIDES: WEEK 06 - USER INTERFACE DEVELOPMENT

---

## SLIDE 1: COVER
# USER INTERFACE DEVELOPMENT
## Pertemuan 6: Membangun Komponen UI Modern

---

## SLIDE 2: AGENDA
1. **Component-Based Design** — Filosofi LEGO
2. **Reusable Components:** Card, Table, Form, Badge, Alert
3. **Dashboard Layout** — Sidebar + Main Content
4. **Design System** — Colors, Spacing, Typography Consistency
5. **Halaman Login & Form** — Modern UI Patterns

---

## SLIDE 3: COMPONENT-BASED DESIGN
**Apa itu komponen?**
Potongan UI yang bisa dipakai ulang:
- Button, Card, Input, Badge, Alert

**Keuntungan:**
- ✅ Reusable — sekali buat, pake di mana saja
- ✅ Consistent — tampilannya pasti sama
- ✅ Maintainable — update 1 file efek ke semua

---

## SLIDE 4: CARD COMPONENT
```html
<div class="bg-white rounded-xl shadow-md
            border border-slate-200 p-6
            hover:shadow-lg transition">
  <div class="w-12 h-12 bg-blue-100
              text-blue-600 rounded-lg
              flex items-center justify-center mb-4">
    💻
  </div>
  <h3 class="text-lg font-bold mb-2">Judul</h3>
  <p class="text-slate-600 text-sm mb-4">
    Deskripsi singkat...
  </p>
  <a href="#" class="text-blue-600 font-semibold
                     text-sm hover:text-blue-800">
    Selengkapnya →
  </a>
</div>
```

---

## SLIDE 5: TABLE COMPONENT
```html
<div class="overflow-x-auto
            bg-white rounded-lg shadow">
  <table class="w-full text-left text-sm">
    <thead class="bg-slate-800 text-white uppercase">
      <tr>
        <th class="px-4 py-3">NIM</th>
        <th class="px-4 py-3">Nama</th>
        <th class="px-4 py-3">Status</th>
      </tr>
    </thead>
    <tbody class="divide-y">
      <tr class="hover:bg-slate-50">
        <td class="px-4 py-3">32026001</td>
        <td class="px-4 py-3">Budi</td>
        <td><span class="bg-green-100 text-green-700
                     px-2 py-1 rounded-full text-xs">✅ Aktif</span></td>
      </tr>
    </tbody>
  </table>
</div>
```

---

## SLIDE 6: FORM COMPONENT
```html
<div class="max-w-md mx-auto bg-white
            rounded-xl shadow p-6">
  <h3 class="text-lg font-bold mb-4">Form Input</h3>
  <div class="mb-4">
    <label class="block text-sm font-semibold mb-1">Nama</label>
    <input type="text"
      class="w-full px-4 py-2 border rounded-lg
             focus:ring-2 focus:ring-blue-500
             focus:border-transparent"
      placeholder="Masukkan nama">
  </div>
  <button class="w-full bg-blue-600 text-white
                 font-bold py-2 rounded-lg
                 hover:bg-blue-700 transition">
    Kirim
  </button>
</div>
```

---

## SLIDE 7: DASHBOARD LAYOUT
```
┌───────────────────────────────────┐
│        NAVBAR (atas)             │
├──────────┬────────────────────────┤
│  SIDEBAR │   MAIN CONTENT         │
│  (kiri)  │   ┌───┬───┬───┬───┐   │
│  Menu 1  │   │ C1│ C2│ C3│ C4│   │
│  Menu 2  │   └───┴───┴───┴───┘   │
│  Menu 3  │   ┌────────────────┐   │
│          │   │    TABLE       │   │
└──────────┴───┴────────────────┘   │
```

Sidebar: w-64, bg-slate-900, text-white
Main: flex-1, p-6

---

## SLIDE 8: DESIGN SYSTEM (KONSISTENSI UI)
**Color Palette (via tailwind.config):**
- primary: `#1e3a5f` (biru gelap)
- secondary: `#f0c040` (emas)
- background: `#f8f9fa`

**Spacing Rule:** p-4, p-6, p-8 — jangan campur-campur

**Typography Rule:** text-xs (label), text-sm (body), text-lg (sub), text-2xl (heading), text-4xl (hero)

**Golden Rule:** Setiap halaman harus terlihat seperti bagian dari keluarga yang sama.

---

## SLIDE 9: DEMO — BUILD DASHBOARD
1. Layout: sidebar + main + navbar
2. Grid 4 cards statistik
3. Table data mahasiswa striped
4. Form tambah data
5. Badges status

---

## SLIDE 10: TUGAS
**Complete Frontend** — semua halaman siap presentasi
- Homepage dengan hero + grid
- Dashboard dengan sidebar
- Form login modern
- Navigasi responsif
- Konsistensi warna & font

**Deadline:** Minggu depan (W07 review)
