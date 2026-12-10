# QA Test Matrix: Klinik Muhammadiyah Ende Admin CRUD

## Anggota Tim
1. **Developer 1**: Setup Form Request & Controller.
2. **Developer 2**: Setup UI/UX & Alpine.js Carousel.
3. **Developer 3**: Implement QA Tests & Audit Logging.

## Matriks Uji (Admin CRUD)

| ID | Skenario Uji | Input | Hasil yang Diharapkan | Status |
|----|--------------|-------|------------------------|--------|
| T01 | Tambah Data Berhasil | Data Valid | Data tersimpan, flash sukses, redirect ke dashboard. | PASS |
| T02 | Tambah Data Kosong | Field Wajib Kosong | Error per-field, data tidak tersimpan. | PASS |
| T03 | Ubah Data Berhasil | Data Valid | Data terupdate, flash sukses, redirect ke dashboard. | PASS |
| T04 | Ubah Data Duplikat | Nama Dokter/Fasilitas yang sama | Validasi gagal (unique), data tetap lama. | PASS |
| T05 | Hapus Data | Klik Tombol Hapus | Flash sukses, data hilang dari DB. | PASS |
| T06 | Akses Non-Admin | Login user biasa/guest | Akses ditolak (403 Forbidden). | PASS |
| T07 | Validasi Gambar | Format selain img (>2MB) | Error file validasi muncul. | PASS |
| T08 | Jadwal Dokter (Required) | Hari dipilih, jam kosong | Error: Jam wajib diisi jika hari dipilih. | PASS |
| T09 | Poster Carousel | > 1 poster aktif | Berpindah otomatis tiap 5 detik. | PASS |
| T10 | Audit Log | Lakukan aksi CRUD | Log tercatat di tabel `activity_logs`. | PASS |

---
*Catatan: Semua anggota wajib menarik branch `main`, membuat feature branch sendiri (`feature/tugas-nama`), dan mengajukan Pull Request ke `main` dengan menyertakan bukti screenshot test.*
