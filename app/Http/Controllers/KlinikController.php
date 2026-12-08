<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Poster, Doctor, Facility, Comment};

class KlinikController extends Controller
{
    public function index() {
        $posters = Poster::where('is_active', true)->orderBy('urutan')->get();
        $doctors = Doctor::with('schedules')->where('status_aktif', true)->get();
        $facilities = Facility::where('is_active', true)->get();
        $comments = Comment::latest()->take(3)->get();
        return view('pages.home', compact('posters', 'doctors', 'facilities', 'comments'));
    }
    public function profil() { return view('pages.profil'); }
    public function dokter() {
        $doctors = Doctor::where('status_aktif', true)->get();
        return view('pages.dokter', compact('doctors'));
    }
    public function jadwal() {
        $doctors = Doctor::with('schedules')->where('status_aktif', true)->get();
        return view('pages.jadwal', compact('doctors'));
    }
    public function fasilitas() {
        $facilities = Facility::where('is_active', true)->get();
        return view('pages.fasilitas', compact('facilities'));
    }
    public function ulasan() {
        $comments = Comment::latest()->get();
        $avg = Comment::avg('rating') ?: 5.0;
        return view('pages.ulasan', compact('comments', 'avg'));
    }
    public function kirimUlasan(Request $request) {
        $request->validate([
            'nama' => 'required|min:3|max:100',
            'email' => 'required|email',
            'komentar' => 'required|min:5|max:500',
            'rating' => 'required|numeric|between:1,5'
        ]);
        Comment::create([
            'id_komentar' => \Illuminate\Support\Str::uuid(),
            'nama_lengkap' => htmlspecialchars($request->nama, ENT_QUOTES, 'UTF-8'),
            'email' => htmlspecialchars($request->email, ENT_QUOTES, 'UTF-8'),
            'isi_komentar' => htmlspecialchars($request->komentar, ENT_QUOTES, 'UTF-8'),
            'rating' => $request->rating
        ]);
        return back()->with('success', 'Ulasan berhasil dikirim!');
    }
}
