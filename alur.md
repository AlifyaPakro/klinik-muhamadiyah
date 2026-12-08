# Alur Sistem Website Klinik Muhammadiyah Ende

Berdasarkan FSD, PRD, dan ERD yang telah disepakati.

## 1. Aktor & Autentikasi (Tabel `Users`)
- **Role:** Hanya 2 (`admin`, `pemilik`).
- **Login:** Masuk menggunakan `username`/`email` dan `password_hash`.
- **RBAC (Role-Based Access Control):**
  - `admin`: Akses penuh CRUD (Create, Read, Update, Delete) pada semua tabel.
  - `pemilik`: Akses *read-only* untuk dashboard statistik dan monitoring data.
- **Tamu/Pengunjung:** Tanpa akun. Bisa melihat seluruh konten publik dan mengirim ulasan.

---

## 2. Alur Pengunjung / Tamu (Guest)
- **Beranda (`/`):**
  - **Poster (Tabel `poster`):** Menampilkan data dengan `is_active = true` sesuai `urutan`. Jika tidak ada data, menampilkan banner default.
  - **Profil Klinik:** Deskripsi statis mengenai sejarah, visi, misi, dan nilai pelayanan.
  - **Lokasi & Kontak:** Alamat fisik lengkap (Kabupaten Ende) yang dapat disalin dan sematan peta interaktif (Google Maps).
  - **Fasilitas (Tabel `facilities`):** Grid fasilitas aktif (`is_active = true`) menampilkan nama, keterangan, dan media gambar/ikon.
  - **Dokter (Tabel `doctors`):** Menampilkan daftar dokter dengan `status_aktif = true` (foto, nama lengkap + gelar, spesialisasi).
  - **Jadwal (Tabel `doctor_schedules`):** Tabel jam praktik mingguan (`senin` - `minggu`) yang tertaut pada masing-masing dokter.
- **Ulasan & Masukan (Tabel `comments`):**
  - **Kirim Komentar (Tanpa Login):** Mengisi `nama_lengkap`, `email`, `rating` (1–5 bintang), dan `isi_komentar`.
  - **Tampilan Publik:** Komentar muncul otomatis di feed ulasan setelah dikirim. Skor rating rata-rata (agregat) dihitung secara real-time.

---

## 3. Alur Admin Web (`admin` Role)
- **Manajemen Poster:** CRUD tabel `poster`. Kolom `id` (FK) mencatat admin pengunggah. Validasi gambar maks 2MB (JPG/PNG/WebP).
- **Manajemen Medis:**
  - **Dokter:** CRUD tabel `doctors`.
  - **Jadwal:** CRUD tabel `doctor_schedules`. Menentukan hari (enum) dan rentang waktu (`jam_selesai` > `jam_mulai`).
- **Manajemen Fasilitas:** CRUD tabel `facilities`. Mengelola sarana klinik dan status tampilannya.
- **Moderasi Komentar:**
  - **Monitoring:** Melihat daftar seluruh ulasan (nama, email, isi, rating).
  - **Hapus:** Menghapus komentar spam, SARA, atau yang tidak pantas.
  - **Tindak Lanjut:** Admin menyalin alamat `email` pengguna secara manual untuk mengirimkan balasan melalui aplikasi email eksternal. **Sistem tidak menyediakan fitur balas langsung.**

---

## 4. Alur Pemilik Klinik (`pemilik` Role)
- **Dashboard Monitoring:** Memantau ringkasan statistik operasional dari seluruh tabel (misal: rata-rata rating kepuasan, total ulasan masuk, jumlah dokter aktif, jadwal praktik).
- **Pembatasan Hak Akses:** Antarmuka pemilik murni bersifat *read-only*. Tidak tersedia tombol tambah, edit, atau hapus data.

---

## 5. Aturan Integritas Data (ERD Constraints)
- **Primary Key (PK):** `id_poster`, `id_dokter`, `id_jadwal`, `id_komentar`, `id_fasilitas` menggunakan tipe `varchar` (direkomendasikan UUID atau string unik).
- **Relasi Poster:** Setiap baris poster harus tertaut ke `Users.id` sebagai admin penanggung jawab.
- **Relasi Jadwal:** `id_dokter` (FK) pada `doctor_schedules` merujuk ke `doctors.id_dokter`. Berlaku aturan `ON DELETE CASCADE` (hapus dokter akan menghapus jadwalnya).
- **Penyaringan Data:** Konten pada sisi publik wajib difilter berdasarkan kolom status (`is_active` atau `status_aktif`).
