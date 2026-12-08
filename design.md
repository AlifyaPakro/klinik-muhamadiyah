# Design Brief: Klinik Muhammadiyah Ende

## 1. Design Principles
1. **Trust-First (Clinically Clean):** Informasi medis harus diutamakan. Ruang putih luas untuk mencegah *cognitive overload*.
2. **Actionable Transparency:** Data ulasan dan jadwal harus bisa diakses dalam < 3 detik.
3. **Inclusive Clarity:** Tipografi tinggi keterbacaan untuk audiens luas (termasuk lansia).

## 2. Visual Direction
- **Mood:** Profesional, hangat, menenangkan, otoritatif.
- **Dihindari:** Tren ilustrasi kartun berlebihan, transisi kompleks yang memperlambat *time-to-content*, palet warna yang terlalu agresif.
- **Referensi:** *Material Design 3* dengan sentuhan *human-centric*.

## 3. Design Tokens
- **Palet Warna:**
    - Primary (Teal - Kesehatan): `#21a698`
    - Accent (Orange - Urgensi/Energi): `#ff7512`
    - Neutral White: `#ffffff`
    - Neutral Gray-50: `#f8fafc`
    - Text Primary: `#0f172a`
    - Text Secondary: `#475569`
- **Tipografi:** *Inter* (Sangat mudah dibaca di layar, x-height proporsional).
    - Base: 16px. Scale: 1.2 (Minor Third).
- **Spacing:** 4px grid system (4, 8, 16, 24, 32, 48, 64).
- **Radius:** 8px (Cards), 12px (Buttons).
- **Shadow:** Soft elevation (`0 4px 6px -1px rgba(0,0,0,0.1)`).

## 4. Screen Inventory
1. **Home:** Hub informasi & carousel poster.
2. **Dokter & Jadwal:** Direktori medis dan tabel praktik mingguan.
3. **Fasilitas:** Informasi sarana dan prasarana klinik.
4. **Ulasan:** Interaksi & transparansi rating pasien.
5. **Dashboard Admin/Pemilik:** Panel autentikasi, manajemen data, dan monitoring.

## 5. User Flow (Journey Utama)
- **Cek Jadwal:** Home → Navigasi ke Jadwal Dokter → Lihat tabel mingguan (Senin–Minggu).
- **Kirim Ulasan:** Home/Ulasan → Isi form (nama, email, bintang 1-5, teks komentar) → Submit langsung tersimpan di database.

## 6. Layout per Screen
- **Header:** Sticky. Logo kiri, nav utama (Beranda, Profil, Jadwal, Fasilitas, Ulasan) kanan.
- **Sectioning:** Kontras warna bergantian (`#ffffff` ke `#f8fafc`) untuk membedakan antar fitur.
- **Primary Action:** Tombol aksen (`#ff7512`) untuk tindakan penting seperti "Kirim Ulasan" atau "Cari Rute".

## 7. Component Library
- **Buttons:** Solid (`#21a698`), Accent (`#ff7512`), Ghost, Outline.
- **Cards:** Surface putih, border-radius 8px, drop shadow halus.
- **Input Field:** Border `#cbd5e1`, focus outline `#21a698`.
- **Badge:** Status aktif (`bg-[#21a698]/10 text-[#21a698]`).

## 8. State Management
- **Empty:** Ilustrasi minimalis + teks "Data belum tersedia".
- **Loading:** Skeleton screens untuk mempercepat persepsi muat data.
- **Error:** Alert banner merah (`#ef4444`) di atas form input.
- **Success:** Toast notification hijau (`#21a698`) selama 3 detik.

## 9. Responsive Behaviour
- **Desktop (1280px+):** Layout grid 12 kolom penuh.
- **Mobile (< 768px):** Single column, menu navigasi berubah menjadi drawer/hamburger.

## 10. Accessibility & Navigation
- **Rasio Kontras:** Minimum 4.5:1 (Memenuhi standar WCAG AA).
- **Focus Order:** Berurutan logis (Header → Main Content → Footer).
- **Keyboard Navigation:** Tombol dan link dapat di-trigger via `Enter`/`Space`.
- **ARIA & Semantic HTML:** Menggunakan tag semantik (`<nav>`, `<main>`, `<section>`), atribut `aria-label` pada tombol ikon, serta `aria-live="polite"` untuk notifikasi.
