@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-slate-50 py-16 md:py-24 border-b border-slate-100 clinic-reveal">
        <!-- Background Blobs -->
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-[#21a698]/5 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-[#ff7512]/5 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="grid lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-6">

                    <h1 class="text-4xl sm:text-5xl lg:text-7xl font-extrabold text-slate-900 leading-tight mb-6">
                        Kesehatan Anda Adalah <span class="text-[#21a698]">Amanah Kami</span>
                    </h1>

                    <p class="text-lg text-slate-600 leading-relaxed mb-8 max-w-xl">
                        Menyediakan pelayanan kesehatan prima dengan sentuhan Islami, didukung oleh tenaga medis profesional
                        dan fasilitas modern untuk kenyamanan Anda sekeluarga.
                    </p>

                    <div class="flex flex-wrap gap-4 mb-10">
                        <a href="{{ route('jadwal') }}"
                            class="px-8 py-4 bg-[#21a698] text-white font-bold rounded-[14px] shadow-neomorph-lg press-active focus-ring-teal cursor-pointer inline-flex items-center gap-2 transition-all hover:bg-[#1c8d81]">
                            <span>Cek Jadwal Dokter</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </a>
                        <a href="{{ route('ulasan') }}"
                            class="px-8 py-4 bg-white text-slate-700 font-bold rounded-[14px] shadow-neomorph press-active focus-ring-teal cursor-pointer inline-flex items-center gap-2 border border-white hover:bg-slate-50 transition-all">
                            <span>Beri Ulasan</span>
                        </a>
                    </div>

                    <div class="grid grid-cols-3 gap-6">
                        <div class="bg-white p-4 rounded-[14px] shadow-neomorph border border-slate-50">
                            <p class="text-2xl font-black text-[#21a698]">24/7</p>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Siaga Layanan</p>
                        </div>
                        <div class="bg-white p-4 rounded-[14px] shadow-neomorph border border-slate-50">
                            <p class="text-2xl font-black text-[#ff7512]">15+</p>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Dokter Spesialis
                            </p>
                        </div>
                        <div class="bg-white p-4 rounded-[14px] shadow-neomorph border border-slate-50">
                            <p class="text-2xl font-black text-slate-900">100%</p>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Kepuasan Pasien
                            </p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6 relative">
                    <div class="relative z-10 p-4 bg-white rounded-[14px] shadow-neomorph-lg border border-slate-50 clinic-float-slow"
                         x-data="{ 
                            active: 0, 
                            count: {{ $posters->count() }},
                            loop() { 
                                if(this.count > 1) {
                                    setInterval(() => { this.active = (this.active + 1) % this.count }, 5000) 
                                }
                            } 
                         }" 
                         x-init="loop()">
                        
                        @if ($posters->count() > 0)
                            <div class="aspect-[4/3] rounded-[14px] overflow-hidden relative bg-slate-100">
                                @foreach($posters as $index => $p)
                                    <div x-show="active === {{ $index }}" 
                                         x-transition:enter="transition ease-out duration-1000"
                                         x-transition:enter-start="opacity-0 transform scale-105"
                                         x-transition:enter-end="opacity-100 transform scale-100"
                                         x-transition:leave="transition ease-in duration-1000"
                                         x-transition:leave-start="opacity-100"
                                         x-transition:leave-end="opacity-0"
                                         class="absolute inset-0">
                                        <img src="{{ asset('storage/' . $p->file_gambar) }}" 
                                             alt="{{ $p->judul }}"
                                             class="w-full h-full object-cover">
                                        
                                        @if($p->judul)
                                        <div class="absolute bottom-0 left-0 right-0 p-6 bg-gradient-to-t from-black/70 via-black/20 to-transparent">
                                            <p class="text-white font-bold text-lg drop-shadow-md">{{ $p->judul }}</p>
                                        </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            
                            @if($posters->count() > 1)
                                <div class="flex justify-center gap-2 mt-4">
                                    @foreach($posters as $index => $p)
                                        <button @click="active = {{ $index }}" 
                                                :class="active === {{ $index }} ? 'bg-[#21a698] w-6' : 'bg-slate-200 w-2'"
                                                class="h-2 rounded-full transition-all duration-300 focus:outline-none"></button>
                                    @endforeach
                                </div>
                            @endif
                        @else
                            <div class="aspect-[4/3] bg-slate-50 rounded-[14px] flex flex-col items-center justify-center p-8 text-center">
                                <svg class="w-24 h-24 text-slate-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                <p class="text-slate-400 font-bold">Klinik Muhammadiyah Ende</p>
                            </div>
                        @endif
                    </div>
                    <!-- Decorative Dots -->
                    <div class="absolute -top-6 -right-6 w-32 h-32 bg-teal-100/30 rounded-full blur-2xl"></div>
                    <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-orange-100/30 rounded-full blur-3xl"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Grid -->
    <section class="py-20 bg-white clinic-reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-black text-slate-900 mb-4">Layanan Unggulan Kami</h2>
                <div class="w-16 h-1.5 bg-[#ff7512] mx-auto rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-4 gap-8">
                <!-- Service 1 -->
                <div
                    class="p-8 bg-white rounded-[14px] shadow-neomorph border border-slate-50 group hover:-translate-y-2 transition-all duration-300 clinic-card-interactive">
                    <div
                        class="w-14 h-14 bg-teal-50 rounded-[14px] flex items-center justify-center text-[#21a698] mb-6 group-hover:bg-[#21a698] group-hover:text-white transition-colors">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Poli Umum</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Pemeriksaan kesehatan dasar dengan dokter
                        berpengalaman untuk segala usia.</p>
                </div>
                <!-- Service 2 -->
                <div
                    class="p-8 bg-white rounded-[14px] shadow-neomorph border border-slate-50 group hover:-translate-y-2 transition-all duration-300 clinic-card-interactive">
                    <div
                        class="w-14 h-14 bg-orange-50 rounded-[14px] flex items-center justify-center text-[#ff7512] mb-6 group-hover:bg-[#ff7512] group-hover:text-white transition-colors">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Poli Gigi</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Perawatan gigi dan mulut lengkap untuk senyum sehat
                        dan percaya diri.</p>
                </div>
                <!-- Service 3 -->
                <div
                    class="p-8 bg-white rounded-[14px] shadow-neomorph border border-slate-50 group hover:-translate-y-2 transition-all duration-300 clinic-card-interactive">
                    <div
                        class="w-14 h-14 bg-teal-50 rounded-[14px] flex items-center justify-center text-[#21a698] mb-6 group-hover:bg-[#21a698] group-hover:text-white transition-colors">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">IGD 24 Jam</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Layanan darurat yang selalu siap membantu Anda kapan
                        saja dibutuhkan.</p>
                </div>
                <!-- Service 4 -->
                <div
                    class="p-8 bg-white rounded-[14px] shadow-neomorph border border-slate-50 group hover:-translate-y-2 transition-all duration-300 clinic-card-interactive">
                    <div
                        class="w-14 h-14 bg-orange-50 rounded-[14px] flex items-center justify-center text-[#ff7512] mb-6 group-hover:bg-[#ff7512] group-hover:text-white transition-colors">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Laboratorium</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Pemeriksaan medis akurat untuk diagnosa yang tepat dan
                        cepat.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Detailed Profile -->
    <section class="py-24 bg-slate-50 clinic-reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-4">
                        <div class="bg-white p-2 rounded-[14px] shadow-neomorph border border-slate-50">
                            <img src="{{ asset('img/foto-klinik.jpg') }}" alt="Klinik"
                                class="w-full h-48 object-cover rounded-[14px]">
                        </div>
                        <div class="bg-white p-2 rounded-[14px] shadow-neomorph border border-slate-50">
                            <div
                                class="bg-teal-500 h-32 rounded-[14px] flex items-center justify-center p-6 text-center">
                                <p class="text-white font-bold leading-tight italic">"Melayani dengan Hati, Menyembuhkan
                                    dengan Izin Ilahi"</p>
                            </div>
                        </div>
                    </div>
                    <div class="pt-12 space-y-4">
                        <div class="bg-white p-2 rounded-[14px] shadow-neomorph border border-slate-50">
                            <div
                                class="bg-orange-500 h-32 rounded-[14px] flex items-center justify-center p-6 text-center">
                                <p class="text-white font-bold text-3xl">Amal Usaha</p>
                            </div>
                        </div>
                        <div class="bg-white p-2 rounded-[14px] shadow-neomorph border border-slate-50">
                            <img src="{{ asset('img/LOGO.png') }}" alt="Muhammadiyah"
                                class="w-full h-48 object-contain p-8">
                        </div>
                    </div>
                </div>

                <div>
                    <h2 class="text-3xl md:text-5xl font-black text-slate-900 mb-8 leading-tight">
                        Membangun Masyarakat <span class="text-[#21a698]">Ende</span> yang Sehat & Berdaya
                    </h2>
                    <p class="text-lg text-slate-600 mb-6 leading-relaxed">
                        Sebagai bagian dari gerakan dakwah Muhammadiyah, klinik kami bukan sekadar tempat pengobatan. Kami
                        adalah wadah pengabdian sosial yang mengutamakan kualitas pelayanan tanpa memandang latar belakang.
                    </p>
                    <p class="text-slate-600 mb-10 leading-relaxed">
                        Komitmen kami tertuang dalam ketersediaan fasilitas yang mumpuni serta keramahan staf yang
                        menjunjung tinggi nilai-nilai Islami dalam setiap interaksi medis.
                    </p>
                    <a href="{{ route('profil') }}"
                        class="px-8 py-4 bg-slate-900 text-white font-bold rounded-[14px] shadow-neomorph press-active cursor-pointer inline-flex items-center gap-3 hover:bg-slate-800 transition-all">
                        <span>Kenali Kami Lebih Dekat</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Facilities Preview -->
    <section class="py-24 bg-white clinic-reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
                <div>
                    <h2 class="text-3xl md:text-4xl font-black text-slate-900 mb-4">Fasilitas Modern</h2>
                    <p class="text-slate-500">Lingkungan bersih dan nyaman untuk proses penyembuhan optimal.</p>
                </div>
                <a href="{{ route('fasilitas') }}"
                    class="text-[#21a698] font-bold hover:underline underline-offset-4 flex items-center gap-2">
                    Semua Fasilitas <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @forelse($facilities->take(3) as $f)
                    <div
                        class="bg-white rounded-[14px] shadow-neomorph border border-slate-50 overflow-hidden group clinic-card-interactive">
                        <div class="h-64 overflow-hidden">
                            @if ($f->media_gambar)
                                <img src="{{ asset('storage/' . $f->media_gambar) }}" alt="{{ $f->nama_fasilitas }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            @else
                                <div class="w-full h-full bg-slate-100 flex items-center justify-center text-slate-300">
                                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="p-8">
                            <h3 class="text-xl font-bold text-slate-900 mb-3">{{ $f->nama_fasilitas }}</h3>
                            <p class="text-slate-500 text-sm leading-relaxed line-clamp-2">
                                {{ $f->keterangan ?? 'Fasilitas pendukung untuk kenyamanan dan ketepatan diagnosa pasien.' }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12 text-slate-400">Belum ada data fasilitas.</div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Doctors Highlight -->
    <section class="py-24 bg-slate-900 text-white relative overflow-hidden clinic-reveal">
        <div class="absolute top-0 right-0 w-1/2 h-full bg-[#21a698]/5 blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-20">
                <h2 class="text-3xl md:text-5xl font-black mb-6 italic">Tenaga Medis <span
                        class="text-[#21a698]">Ahli</span></h2>
                <p class="text-slate-400 max-w-2xl mx-auto">Bersama dokter-dokter profesional yang siap mendedikasikan diri
                    untuk kesehatan Anda.</p>
            </div>

            <div class="grid md:grid-cols-4 gap-8">
                @forelse($doctors->take(4) as $doc)
                    <div class="text-center group">
                        <div
                            class="w-48 h-48 mx-auto mb-6 rounded-full border-4 border-[#21a698]/20 p-2 group-hover:border-[#21a698] transition-all">
                            @if ($doc->foto_profil)
                                <img src="{{ asset('storage/' . $doc->foto_profil) }}" alt="Dokter"
                                    class="w-full h-full object-cover rounded-full">
                            @else
                                <div
                                    class="w-full h-full bg-slate-800 rounded-full flex items-center justify-center text-slate-600">
                                    <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <h3 class="text-xl font-bold mb-1">{{ $doc->nama_lengkap }}</h3>
                        <p class="text-[#21a698] text-sm font-bold uppercase tracking-widest">{{ $doc->spesialisasi }}</p>
                    </div>
                @empty
                    <div class="col-span-4 text-center py-12 text-slate-600">Belum ada data dokter.</div>
                @endforelse
            </div>

            <div class="mt-20 text-center">
                <a href="{{ route('jadwal') }}"
                    class="px-10 py-5 bg-[#21a698] text-white font-black rounded-[14px] shadow-lg press-active hover:bg-[#1c8d81] transition-all inline-block">
                    Lihat Semua Jadwal & Dokter
                </a>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-24 bg-white clinic-reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-black text-slate-900 mb-4">Suara Pasien</h2>
                <p class="text-slate-500">Pengalaman berharga dari mereka yang telah kami layani.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @forelse($comments as $i => $c)
                    <div
                        class="{{ ['bg-teal-50', 'bg-orange-50', 'bg-slate-50'][$i % 3] }} p-8 rounded-[14px] shadow-neomorph-sm border border-white relative clinic-card-interactive">
                        <div class="text-slate-300 absolute top-8 right-8">
                            <svg class="w-12 h-12 opacity-50" fill="currentColor" viewBox="0 0 32 32">
                                <path d="M10 8v8h6v-8h-6zm12 0v8h6v-8h-6zM10 18h6v4h-6v-4zm12 0h6v4h-6v-4z" />
                            </svg>
                        </div>
                        <div class="flex text-amber-400 gap-0.5 mb-4 relative z-10">
                            @for ($s = 0; $s < $c->rating; $s++)
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            @endfor
                        </div>
                        <p class="text-slate-700 leading-relaxed mb-8 relative z-10">"{{ $c->isi_komentar }}"</p>
                        <div class="flex items-center gap-4">
                            <div
                                class="w-12 h-12 bg-white rounded-full flex items-center justify-center font-bold text-[#21a698] shadow-sm">
                                {{ substr($c->nama_lengkap, 0, 1) }}
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">{{ $c->nama_lengkap }}</h4>
                                <p class="text-xs text-slate-400 uppercase tracking-widest">
                                    {{ $c->created_at?->diffForHumans() }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12">
                        <p class="text-slate-400 mb-4">Belum ada ulasan dari pasien.</p>
                        <a href="{{ route('ulasan') }}"
                            class="text-[#21a698] font-bold hover:underline underline-offset-4">Jadilah yang pertama
                            memberi ulasan</a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Bottom CTA -->
    <section class="py-20">
        <div class="max-w-5xl mx-auto px-4">
            <div
                class="bg-gradient-to-br from-[#21a698] to-[#14786e] rounded-[14px] p-12 text-center text-white shadow-neomorph-lg relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-full opacity-10">
                    <svg class="w-full h-full" fill="none" viewBox="0 0 100 100" preserveAspectRatio="none">
                        <path d="M0 100 C 20 0 50 0 100 100 Z" fill="white" />
                    </svg>
                </div>
                <h2 class="text-3xl md:text-5xl font-black mb-6 relative z-10">Butuh Konsultasi Medis?</h2>
                <p class="text-teal-50 text-lg mb-10 max-w-2xl mx-auto relative z-10">Jangan tunda kesehatan Anda. Hubungi
                    kami atau datang langsung ke klinik untuk mendapatkan pelayanan terbaik.</p>
                <div class="flex flex-wrap justify-center gap-6 relative z-10">
                    <a href="tel:08123456789"
                        class="px-8 py-4 bg-white text-[#21a698] font-black rounded-[14px] shadow-xl press-active flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        0812-3456-789
                    </a>
                    <a href="https://maps.google.com" target="_blank"
                        class="px-8 py-4 bg-[#ff7512] text-white font-black rounded-[14px] shadow-xl press-active flex items-center gap-3 border border-[#ff7512]">
                        Petunjuk Lokasi
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
