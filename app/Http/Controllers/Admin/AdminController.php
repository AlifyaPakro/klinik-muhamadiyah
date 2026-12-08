<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Poster, Doctor, DoctorSchedule, Facility, Comment, ActivityLog};

class AdminController extends Controller
{
    public function dashboard()
    {
        $posters = Poster::all();
        $doctors = Doctor::with('schedules')->get();
        $facilities = Facility::all();
        $comments = Comment::latest()->get();
        $logs = ActivityLog::with('user')->latest()->take(10)->get();

        return view('admin.dashboard', compact('posters', 'doctors', 'facilities', 'comments', 'logs'));
    }

    public function storePoster(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:150',
            'file_gambar' => 'required|image|max:2048'
        ]);

        $path = $request->file('file_gambar')->store('posters', 'public');

        Poster::create([
            'id_poster' => \Illuminate\Support\Str::uuid(),
            'id' => auth()->id(),
            'judul' => $request->judul,
            'deskripsi_singkat' => $request->deskripsi_singkat,
            'file_gambar' => $path,
            'is_active' => $request->has('is_active'),
            'urutan' => $request->urutan ?? 0
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'aksi' => 'Tambah Poster',
            'deskripsi' => 'Menambahkan poster carousel baru: ' . $request->judul
        ]);

        return back()->with('success', 'Poster berhasil ditambahkan!');
    }

    public function destroyPoster($id)
    {
        $poster = Poster::findOrFail($id);
        \Illuminate\Support\Facades\Storage::disk('public')->delete($poster->file_gambar);
        $poster->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'aksi' => 'Hapus Poster',
            'deskripsi' => 'Menghapus poster ID: ' . $id
        ]);

        return back()->with('success', 'Poster berhasil dihapus!');
    }

    public function storeDoctor(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|max:120',
            'spesialisasi' => 'required|max:100',
            'foto_profil' => 'nullable|image|max:2048'
        ]);

        $path = $request->hasFile('foto_profil') ? $request->file('foto_profil')->store('doctors', 'public') : null;

        $docId = \Illuminate\Support\Str::uuid();
        Doctor::create([
            'id_dokter' => $docId,
            'nama_lengkap' => $request->nama_lengkap,
            'spesialisasi' => $request->spesialisasi,
            'foto_profil' => $path,
            'status_aktif' => true
        ]);

        if ($request->filled('hari')) {
            DoctorSchedule::create([
                'id_jadwal' => \Illuminate\Support\Str::uuid(),
                'id_dokter' => $docId,
                'hari' => $request->hari,
                'jam_mulai' => $request->jam_mulai,
                'jam_selesai' => $request->jam_selesai,
                'keterangan' => $request->keterangan
            ]);
        }

        ActivityLog::create([
            'user_id' => auth()->id(),
            'aksi' => 'Tambah Dokter',
            'deskripsi' => 'Menambahkan dokter: ' . $request->nama_lengkap
        ]);

        return back()->with('success', 'Data dokter berhasil disimpan!');
    }

    public function updateDoctor(Request $request, $id)
    {
        $request->validate([
            'nama_lengkap' => 'required|max:120',
            'spesialisasi' => 'required|max:100',
            'foto_profil' => 'nullable|image|max:2048',
            'hari' => 'nullable|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
            'jam_mulai' => 'nullable|required_with:hari',
            'jam_selesai' => 'nullable|required_with:hari',
        ]);

        $doc = Doctor::findOrFail($id);

        if ($request->hasFile('foto_profil')) {
            if ($doc->foto_profil) \Illuminate\Support\Facades\Storage::disk('public')->delete($doc->foto_profil);
            $doc->foto_profil = $request->file('foto_profil')->store('doctors', 'public');
        }
        $doc->nama_lengkap = $request->nama_lengkap;
        $doc->spesialisasi = $request->spesialisasi;
        $doc->save();

        if ($request->filled('hari')) {
            $doc->schedules()->delete();
            DoctorSchedule::create([
                'id_jadwal' => \Illuminate\Support\Str::uuid(),
                'id_dokter' => $doc->id_dokter,
                'hari' => $request->hari,
                'jam_mulai' => $request->jam_mulai,
                'jam_selesai' => $request->jam_selesai,
                'keterangan' => $request->keterangan,
            ]);
        }

        ActivityLog::create([
            'user_id' => auth()->id(),
            'aksi' => 'Edit Dokter',
            'deskripsi' => 'Mengubah data dokter: ' . $doc->nama_lengkap
        ]);

        return back()->with('success', 'Data dokter berhasil diubah!');
    }

    public function destroyDoctor($id)
    {
        $doc = Doctor::findOrFail($id);
        if ($doc->foto_profil) \Illuminate\Support\Facades\Storage::disk('public')->delete($doc->foto_profil);
        $doc->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'aksi' => 'Hapus Dokter',
            'deskripsi' => 'Menghapus dokter ID: ' . $id
        ]);

        return back()->with('success', 'Data dokter berhasil dihapus!');
    }

    public function storeFacility(Request $request)
    {
        $request->validate([
            'nama_fasilitas' => 'required|max:120',
            'media_gambar' => 'nullable|image|max:2048'
        ]);

        $path = $request->hasFile('media_gambar') ? $request->file('media_gambar')->store('facilities', 'public') : null;

        Facility::create([
            'id_fasilitas' => \Illuminate\Support\Str::uuid(),
            'nama_fasilitas' => $request->nama_fasilitas,
            'keterangan' => $request->keterangan,
            'media_gambar' => $path,
            'is_active' => true
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'aksi' => 'Tambah Fasilitas',
            'deskripsi' => 'Menambahkan fasilitas: ' . $request->nama_fasilitas
        ]);

        return back()->with('success', 'Fasilitas berhasil ditambahkan!');
    }

    public function updateFacility(Request $request, $id)
    {
        $request->validate([
            'nama_fasilitas' => 'required|max:120',
            'media_gambar' => 'nullable|image|max:2048'
        ]);

        $fac = Facility::findOrFail($id);

        if ($request->hasFile('media_gambar')) {
            if ($fac->media_gambar) \Illuminate\Support\Facades\Storage::disk('public')->delete($fac->media_gambar);
            $fac->media_gambar = $request->file('media_gambar')->store('facilities', 'public');
        }
        $fac->nama_fasilitas = $request->nama_fasilitas;
        $fac->keterangan = $request->keterangan;
        $fac->save();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'aksi' => 'Edit Fasilitas',
            'deskripsi' => 'Mengubah data fasilitas: ' . $fac->nama_fasilitas
        ]);

        return back()->with('success', 'Fasilitas berhasil diubah!');
    }

    public function destroyFacility($id)
    {
        $fac = Facility::findOrFail($id);
        if ($fac->media_gambar) \Illuminate\Support\Facades\Storage::disk('public')->delete($fac->media_gambar);
        $fac->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'aksi' => 'Hapus Fasilitas',
            'deskripsi' => 'Menghapus fasilitas ID: ' . $id
        ]);

        return back()->with('success', 'Fasilitas berhasil dihapus!');
    }

    public function destroyComment($id)
    {
        Comment::findOrFail($id)->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'aksi' => 'Hapus Komentar',
            'deskripsi' => 'Menghapus ulasan ID: ' . $id
        ]);

        return back()->with('success', 'Komentar berhasil dihapus!');
    }
}
