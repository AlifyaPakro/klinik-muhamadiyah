@extends('layouts.app')

@section('content')
<!-- Hero / Carousel Section -->
<section id="beranda" class="relative bg-slate-100 overflow-hidden">
    <div class="max-w-7xl mx-auto">
        <div class="relative z-10 py-16 md:py-24 lg:py-32 px-4 sm:px-6 lg:px-8">
            <div class="lg:w-1/2">
                <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    Pelayanan Kesehatan <span class="text-teal-primary">Terpercaya</span> untuk Keluarga Anda.
                </h1>
                <p class="mt-6 text-lg text-slate-600 leading-relaxed">
                    Klinik Muhammadiyah Ende hadir dengan tenaga medis profesional dan fasilitas modern untuk memastikan kesehatan Anda terjaga.
                </p>
                <div class="mt-10 flex gap-4">
                    <a href="#jadwal" class="px-6 py-3 bg-teal-primary text-white font-semibold rounded-[14px] hover:opacity-90 transition">Lihat Jadwal</a>
                    <a href="#ulasan" class="px-6 py-3 border-2 border-teal-primary text-teal-primary font-semibold rounded-[14px] hover:bg-teal-50 transition">Beri Ulasan</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Fallback Image for Hero -->
    <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2">
        <div class="h-56 w-full bg-slate-200 sm:h-72 md:h-96 lg:w-full lg:h-full flex items-center justify-center text-slate-400">
            <svg class="h-24 w-24" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14zM12 6c-3.31 0-6 2.69-6 6s2.69 6 6 6 6-2.69 6-6-2.69-6-6-6zm0 10c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4z"/></svg>
        </div>
    </div>
</section>

<!-- Profil Section -->
<section id="profil" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-slate-900">Profil Klinik</h2>
            <div class="mt-2 h-1 w-20 bg-orange-accent mx-auto"></div>
        </div>
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                <h3 class="text-2xl font-semibold text-teal-primary">Visi & Misi</h3>
                <p class="text-slate-600 leading-relaxed">
                    Menjadi pusat pelayanan kesehatan primer yang unggul, profesional, dan berlandaskan nilai-nilai Al-Islam Kemuhammadiyahan di Kabupaten Ende.
                </p>
                <ul class="space-y-3 text-slate-600">
                    <li class="flex items-start gap-3">
                        <span class="text-orange-accent mt-1">●</span>
                        Memberikan pelayanan kesehatan bermutu dan terjangkau.
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-orange-accent mt-1">●</span>
                        Meningkatkan profesionalisme SDM secara berkelanjutan.
                    </li>
                </ul>
            </div>
            <div class="bg-slate-50 p-8 rounded-[14px] border border-slate-100">
                <h3 class="text-xl font-semibold mb-4 text-slate-900">Sejarah Singkat</h3>
                <p class="text-slate-600 text-sm leading-loose">
                    Didirikan sebagai bentuk pengabdian Muhammadiyah untuk masyarakat Ende, klinik ini terus berkembang meningkatkan sarana dan layanan medis untuk menjangkau seluruh lapisan masyarakat.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Jadwal Section -->
<section id="jadwal" class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-slate-900">Jadwal Praktik Dokter</h2>
            <p class="mt-4 text-slate-500">Temukan waktu pelayanan yang sesuai dengan kebutuhan Anda.</p>
        </div>
        
        <div class="overflow-x-auto bg-white rounded-[14px] shadow-sm border border-slate-200">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-teal-primary text-white">
                        <th class="px-6 py-4 font-semibold uppercase text-xs tracking-wider">Dokter</th>
                        <th class="px-6 py-4 font-semibold uppercase text-xs tracking-wider">Spesialisasi</th>
                        <th class="px-6 py-4 font-semibold uppercase text-xs tracking-wider">Hari</th>
                        <th class="px-6 py-4 font-semibold uppercase text-xs tracking-wider">Jam</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <!-- Sample Row -->
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-teal-50 flex items-center justify-center text-teal-primary">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                </div>
                                <span class="font-medium text-slate-900">dr. Sample Name, Sp.PD</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-slate-600">Penyakit Dalam</td>
                        <td class="px-6 py-4 text-slate-600">Senin, Rabu, Jumat</td>
                        <td class="px-6 py-4 text-slate-600">08:00 - 12:00</td>
                    </tr>
                    <tr class="bg-slate-50/50">
                        <td colspan="4" class="px-6 py-4 text-center text-slate-400 text-sm">
                            Data dokter lainnya akan muncul secara otomatis.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Lokasi Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12">
            <div>
                <h2 class="text-3xl font-bold text-slate-900 mb-6">Lokasi Kami</h2>
                <div class="space-y-4">
                    <p class="text-slate-600 flex items-start gap-3">
                        <svg class="h-6 w-6 text-orange-accent shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        Jl. Gatot Subroto No. XX, Kelurahan Mautapaga, Kecamatan Ende Timur, Kabupaten Ende, NTT.
                    </p>
                    <a href="https://maps.google.com" target="_blank" class="inline-flex items-center gap-2 px-5 py-2.5 bg-orange-accent text-white font-medium rounded-[14px] hover:opacity-90 transition">
                        Buka Petunjuk Arah
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                    </a>
                </div>
            </div>
            <div class="h-64 md:h-80 bg-slate-100 rounded-[14px] overflow-hidden border border-slate-200">
                <!-- Map Placeholder -->
                <div class="w-full h-full flex items-center justify-center text-slate-400 italic">
                    Map Interactive Embed Placeholder
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Ulasan Section -->
<section id="ulasan" class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-5 gap-12">
            <!-- Sidebar: Agregat -->
            <div class="lg:col-span-2">
                <h2 class="text-3xl font-bold text-slate-900 mb-8 text-center lg:text-left">Apa Kata Pasien Kami?</h2>
                <div class="bg-white p-8 rounded-[14px] shadow-sm border border-slate-200 text-center">
                    <div class="text-5xl font-bold text-teal-primary">4.8</div>
                    <div class="flex justify-center my-3 text-orange-accent">
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                    </div>
                    <div class="text-slate-500 text-sm">Berdasarkan 120+ ulasan pasien</div>
                </div>
                
                <!-- Form Ulasan -->
                <div class="mt-8 bg-white p-6 rounded-[14px] border border-slate-200">
                    <h3 class="font-semibold mb-4">Berikan Ulasan Anda</h3>
                    <form action="#" method="POST" class="space-y-4">
                        <div>
                            <label class="block text-xs font-medium text-slate-500 uppercase mb-1">Nama Lengkap</label>
                            <input type="text" name="nama" class="w-full px-4 py-2 rounded-[14px] border border-slate-200 focus:ring-2 focus:ring-teal-primary focus:border-teal-primary transition" required>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-500 uppercase mb-1">Email</label>
                            <input type="email" name="email" class="w-full px-4 py-2 rounded-[14px] border border-slate-200 focus:ring-2 focus:ring-teal-primary focus:border-teal-primary transition" required>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-500 uppercase mb-1">Rating</label>
                            <select name="rating" class="w-full px-4 py-2 rounded-[14px] border border-slate-200 focus:ring-2 focus:ring-teal-primary focus:border-teal-primary transition">
                                <option value="5">5 Bintang - Sangat Puas</option>
                                <option value="4">4 Bintang - Puas</option>
                                <option value="3">3 Bintang - Cukup</option>
                                <option value="2">2 Bintang - Kurang</option>
                                <option value="1">1 Bintang - Sangat Kurang</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-500 uppercase mb-1">Komentar</label>
                            <textarea name="isi" rows="3" class="w-full px-4 py-2 rounded-[14px] border border-slate-200 focus:ring-2 focus:ring-teal-primary focus:border-teal-primary transition" required></textarea>
                        </div>
                        <button type="submit" class="w-full py-3 bg-teal-primary text-white font-bold rounded-[14px] hover:opacity-90 transition">Kirim Ulasan</button>
                    </form>
                </div>
            </div>
            
            <!-- Feed Ulasan -->
            <div class="lg:col-span-3 space-y-6">
                <!-- Sample Card -->
                <div class="bg-white p-6 rounded-[14px] shadow-sm border border-slate-200">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <div class="font-bold text-slate-900">Pasien Terhormat</div>
                            <div class="text-xs text-slate-400">2 jam yang lalu</div>
                        </div>
                        <div class="flex text-orange-accent scale-75 origin-right">
                             <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                             <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                             <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                             <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                             <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                        </div>
                    </div>
                    <p class="text-slate-600 leading-relaxed italic">
                        "Pelayanan sangat ramah dan dokter menjelaskan dengan sangat detail. Sangat terbantu dengan jadwal yang akurat di website ini."
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection