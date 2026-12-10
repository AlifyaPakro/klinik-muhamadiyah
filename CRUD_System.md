# Sistem CRUD Klinik Muhammadiyah Ende

> File ini menyajikan **penjelasan sederhana** tentang sistem Create‑Read‑Update‑Delete (CRUD) untuk setiap halaman/entitas, serta **aturan validasi** yang digunakan. Cocok untuk klienter non‑technical.

---

## 1. Dashboard (Index / Pencarian)

| Fungsi | Cara |
|--------|------|
| **Lihat semua posting** | `GET /dashboard` → `KlinikController::dashboard()` |
| **Lihat semua dokter** | `GET /doctor` (view `pages.dokter`) |
| **Lihat semua fasilitas** | `GET /facility` (view `pages.fasilitas`) |
| **Lihat komentar terbaru** | `GET /ulasan` → `Comment::latest()->take(3)->get()` |

*Di halaman beranda (`home.blade.php`), poster aktif pertama ditampilkan.*

---

## 2. Poster

### Endpoint
| Operasi | METHOD + Path | Controller Method | Request Class |
|---------|---------------|------------------|---------------|
| **Create** | `POST /poster` | `createPoster(StorePosterRequest $request)` | `StorePosterRequest` |
| **Read** | `GET /poster/{id}` (detail) | `findOrFail` | – |
| **Update** | `PUT /poster/{id}` | `updatePoster($id, UpdatePosterRequest $request)` | `UpdatePosterRequest` |
| **Delete** | `DELETE /poster/{id}` | `deletePoster($id)` | – |

### List (Beranda)
```blade
@if ($posters->count() > 0)
    <div class="aspect-[4/3] rounded-[14px] overflow-hidden">
        @foreach($posters as $p)
            <img src="{{ asset('storage/' . $p->file_gambar) }}" alt="{{ $p->judul }}">
        @endforeach
    </div>
```

### Create Form (`StorePosterRequest`)
| Field | Type | Wajib? | Max/Limit | Pesan Error |
|-------|------|--------|-----------|-------------|
| JUDUL | string | ✅ Yes | 150 karakter | *Nama lengkap dokter wajib diisi.* (adapt untuk poster) |
| FILE_GAMBAR | image | ✅ Yes | 2 MB (2048 KB) | *File foto profil harus berupa gambar.* |
| DESKRIPSI_SINGKAT | string | ❌ Tidak | — | *(optional)* |
| IS_ACTIVE | boolean | ❌ Tidak | — | *(pilih apakah aktif atau tidak)* |
| URUTAN | integer | ❌ Tidak | — | *(urutan penayuan)* |

### Flash Message
- Success: **"Poster berhasil ditambahkan!"**, **"Poster berhasil diperbarui!"**, **"Poster berhasil dihapus!"**.

### Audit Log
```php
ActivityLog::create([
    'user_id' => auth()->id(),
    'aksi'    => 'Tambah Poster',
    'deskripsi' => 'Menambahkan poster carousel baru: ' . $request->judul
]);
```

---

## 3. Doctor

### Endpoint
| Operasi | METHOD + Path | Controller Method | Request Class |
|---------|---------------|------------------|---------------|
| **Create** | `POST /doctor` | `createDoctor(StoreDoctorRequest $request)` | `StoreDoctorRequest` |
| **Read** | `GET /doctor` (detail) | `findOrFail` | – |
| **Update** | `PUT /doctor/{id}` | `updateDoctor($id, UpdateDoctorRequest $request)` | `UpdateDoctorRequest` |
| **Delete** | `DELETE /doctor/{id}` | `deleteDoctor($id)` | – |

### List (Beranda)
```blade
@forelse($doctors->take(4) as $doc)
    <div class="text-center group mb-6 rounded-full border-4 border-[#21a698]/20 p-2">
        <img src="{{ asset('storage/' . $doc->foto_profil) }}" alt="Dokter"><br>
        <h3 class="font-bold text-xl mb-1">{{ $doc->nama_lengkap }}</h3>
        <p class="text-[#21a698] font-bold uppercase tracking-widest">{{ $doc->spesialisasi }}</p>
    </div>
@endforelse
```

### Create Form (`StoreDoctorRequest`)
| Field | Type | Wajib? | Max/Limit | Pesan Error |
|-------|------|--------|-----------|-------------|
| NAMA_LENGAPK | string | ✅ Yes | 120 karakter | *Nama lengkap dokter wajib diisi.* |
| SPESIALISASI | string | ✅ Yes | 100 karakter | *Spesialisasi dokter wajib diisi.* |
| FOTO_PROFIL | image | ✅ Yes | 2 MB | *File harus berupa gambar.* |
| HARI | string | ❌ Tidak | – | *Pilihan hari: senin, selasa, …* |
| JAM_MULAI | string | ❌ Tidak | – | *Jam mulai wajib jika hari dipilih.* |
| JAM SELESAI | string | ❌ Tidak | – | *Jam selesai wajib jika hari dipilih.* |
| KETERANGAN | string | ❌ Tidak | – | *(tegas informasi tambahan)* |

### Update Form (`UpdateDoctorRequest`)
Same field rules as `StoreDoctorRequest` (wajib sama).

### Delete
- `DELETE /doctor/{id}` → `destroyDoctor($id)`.

### Flash & Audit
- Success: **"Data dokter berhasil disimpan!"**.
- Update: **"Data dokter berhasil diubah!"**.
- Delete: **"Data dokter berhasil dihapus!"**.

### Audit Log
```php
ActivityLog::create([
    'user_id' => auth()->id(),
    'aksi'    => 'Tambah Dokter',
    'deskripsi' => 'Menambahkan dokter: ' . $request->nama_lengkap
]);
```

---

## 4. Facility

### Endpoint
| Operasi | METHOD + Path | Controller Method | Request Class |
|---------|---------------|------------------|---------------|
| **Create** | `POST /facility` | `createFacility(StoreFacilityRequest $request)` | `StoreFacilityRequest` |
| **Read** | `GET /facility` (detail) | `findOrFail` | – |
| **Update** | `PUT /facility/{id}` | `updateFacility($id, UpdateFacilityRequest $request)` | `UpdateFacilityRequest` |
| **Delete** | `DELETE /facility/{id}` | `deleteFacility($id)` | – |

### List (Beranda)
```blade
@forelse($facilities->take(3) as $f)
    <div class="bg-white rounded-[14px] shadow-neomorph border border-slate-50 overflow-hidden">
        <img src="{{ asset('storage/' . $f->media_gambar) }}" alt="{{ $f->nama_fasilitas }}">
        <div class="p-8"><h3 class="text-xl font-bold mb-3">{{ $f->nama_fasilitas }}</h3><p class="text-slate-500 text-sm leading-relaxed">{{ $f->keterangan ?? 'Fasilitas pendukung...' }}</p></div>
    </div>
@endforelse
```

### Create Form (`StoreFacilityRequest`)
| Field | Type | Wajib? | Max/Limit | Pesan Error |
|-------|------|--------|-----------|-------------|
| NAMA_FASILIAS | string | ✅ Yes | 120 karakter | *Nama fasilitas wajib diisi.* |
| KETERANGAN | string | ❌ Tidak | — | *(tegas purpose)* |
| MEDIA_GAMBAR | image | ✅ Yes | 2 MB | *File harus berupa gambar.* |

### Update Form (`UpdateFacilityRequest`)
Same field rules as `StoreFacilityRequest`.

### Delete
- `DELETE /facility/{id}` → `destroyFacility($id)`.

### Flash & Audit
- Success: **"Fasilitas berhasil ditambahkan!"**.
- Update: **"Fasilitas berhasil diubah!"**.
- Delete: **"Fasilitas berhasil dihapus!"**.

### Audit Log
```php
ActivityLog::create([
    'user_id' => auth()->id(),
    'aksi'    => 'Tambah Fasilitas',
    'deskripsi' => 'Menambahkan fasilitas: ' . $request->nama_fasilitas
]);
```

---

## 5. Komentar (Ulasan)

No halaman khusus, tapi ada endpoint publik `POST /comment` (melalui `kirimUlasan`):

| Operasi | METHOD + Path | Controller Method | Request Class |
|---------|---------------|------------------|---------------|
| **Create** | `POST /comment` | `kirimUlasan(Request $request)` | `CommentRequest` (field: nama, email, komentar, rating) |
| **Read** | `GET /ulasan` | `Comment::latest()->take(3)->get()` |
| **Delete** | `DELETE /comment/{id}` | `destroyComment($id)` |

### Create Form (`CommentRequest`)
| Field | Type | Wajib? | Min/Max | Pesan Error |
|-------|------|--------|--------|-------------|
| NAMA | string | ✅ Yes | 3–100 char | *Nama wajib diisi.* |
| EMAIL | string | ✅ Yes | – | *Email wajib valid.* |
| KOMENTAR | string | ✅ Yes | 5–500 char | *Komentar wajib diisi.* |
| RATING | numeric | ✅ Yes | 1.0–5.0 | *Rating harus angka antara 1 sampai 5.* |

### Delete
- `DELETE /comment/{id}` → `destroyComment($id)`.

### Flash & Audit
- Success: **"Ulasan berhasil dikirim!"**.
- Delete: **"Komentar berhasil dihapus!"**.

### Audit Log
```php
ActivityLog::create([
    'user_id' => auth()->id(),
    'aksi'    => 'Kirim Ulasan',
    'deskripsi' => '…'
]);
```

---

## 6. Aturan Validasi (Form Request)

### `StorePosterRequest`
```php
public function rules(): array
{
    return [
        'judul'       => ['required','string','max:150'],
        'file_gambar' => ['required','image','max:2048'],
        'deskripsi_singkat' => ['nullable','string'],
        'is_active'   => ['nullable','boolean'],
        'urutan'      => ['nullable','integer']
    ];
}
```

### `StoreDoctorRequest`
```php
public function rules(): array
{
    return [
        'nama_lengkap' => ['required','string','max:120'],
        'spesialisasi' => ['required','string','max:100'],
        'foto_profil'  => ['nullable','image','max:2048'],
        'hari'         => ['nullable','in:senin,selasa,rabu,kamis,jumat,sabtu,minggu'],
        'jam_mulai'    => ['nullable','required_with:hari'],
        'jam_selesai'  => ['nullable','required_with:hari'],
        'keterangan'   => ['nullable','string']
    ];
}
```

### `StoreFacilityRequest`
```php
public function rules(): array
{
    return [
        'nama_fasilitas' => ['required','string','max:120'],
        'keterangan'      => ['nullable','string'],
        'media_gambar'    => ['nullable','image','max:2048']
    ];
}
```

### `UpdateDoctorRequest` & `UpdateFacilityRequest`
Identik dengan `StoreDoctorRequest` & `StoreFacilityRequest` (tidak perlu mengubah lagi).

### `UpdatePosterRequest` (ringkas)
```php
public function rules(): array
{
    return [
        'judul'       => ['required','string','max:150'],
        'file_gambar' => ['required','image','max:2048'],
        'deskripsi_singkat' => ['nullable','string'],
        'is_active'   => ['nullable','boolean'],
        'urutan'      => ['nullable','integer']
    ];
}
```

---

## 7. Perluasan (Optional)

- **Carousel Otomatis** di halaman beranda sudah menggunakan Alpine.js, berganti setiap 5 detik.
- Jika ingin navigasi swipe touch mobile, tambahkan library Swiper/Slick.

---

## 8. Flash Messages Ringkasan

| Aksi | Flash Message |
|------|---------------|
| Tambah (Create) | `"Poster berhasil ditambahkan!"`<br>"Dokter berhasil disimpan!"<br>"Fasilitas berhasil ditambahkan!"` |
| Edit (Update) | `"Poster berhasil diperbarui!"`<br>"Dokter berhasil diubah!"<br>"Fasilitas berhasil diubah!"` |
| Hapus (Delete) | `"Poster berhasil dihapus!"`<br>"Dokter berhasil dihapus!"<br>"Fasilitas berhasil dihapus!"` |
| Kirim Ulasan | `"Ulasan berhasil dikirim!"` |
| Destroy Komentar | `"Komentar berhasil dihapus!"` |

---

## 9. Audit Logging (Catatan)

Setiap operasi (`create`, `update`, `delete`) menulis ke tabel `activity_logs`:

```php
ActivityLog::create([
    'user_id' => auth()->id(),
    'aksi'    => 'Tambah Poster'|'Edit Poster'|'Hapus Poster'|'Tambah Dokter'|'Edit Dokter'|'Hapus Dokter'|...
    'deskripsi' => '…'
]);
```

---

## 10. Middleware & Security

- Semua route admin dilindungi oleh middleware **`auth,admin`**.
- Hanya user dengan role **`admin`** dapat akses.
- Login: `admin@klinik.com` / `password`.

---

### 📌 Catatan Akhir
- File-form request sudah memiliki pesan error per kolom.
- Untuk memastikan data unik: tambahkan `unique: ['nama_lengkap']` pada `StoreDoctorRequest` dan `unique: ['nama_fasilitas']` pada `StoreFacilityRequest`.
- QA matrix lengkap ada di file `TESTING.md` (10 skenario).

Semoga penjelasan ini mudah dipahami oleh klienter! Jika ada pertanyaan lebih lanjut, silakan bertanya.
