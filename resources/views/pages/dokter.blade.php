@extends('layouts.app')

@section('title', 'Tim Dokter')

@section('content')
    <!-- Header Section -->
    <section class="relative overflow-hidden bg-slate-50 py-16 md:py-24 border-b border-slate-100 clinic-reveal">
        <!-- Background Blobs -->
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-[#21a698]/5 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-[#ff7512]/5 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="max-w-3xl mx-auto text-center">

                <h1 class="text-4xl md:text-6xl font-black text-slate-900 leading-tight mb-6">
                    Tim <span class="text-[#21a698]">Dokter</span> Kami
                </h1>

                <p class="text-lg text-slate-600 leading-relaxed mb-8">
                    Menghadirkan keahlian medis terbaik dengan dedikasi sepenuh hati untuk kesehatan Anda dan keluarga di Ende.
                </p>
                
                <div class="flex items-center justify-center gap-3">
                    <div class="w-16 h-1.5 bg-[#21a698] rounded-full"></div>
                    <div class="w-8 h-1.5 bg-[#ff7512] rounded-full"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Doctors Grid -->
    <section class="py-24 bg-white relative clinic-reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-12">
                @forelse($doctors as $doc)
                <div class="group clinic-card-interactive">
                    <div class="relative mb-8">
                        <!-- Neumorphic Photo Frame -->
                        <div class="p-4 bg-white rounded-[14px] shadow-neomorph border border-slate-50 transition-all duration-500 group-hover:shadow-neomorph-lg group-hover:-translate-y-2">
                            <div class="aspect-[4/5] rounded-[14px] overflow-hidden bg-slate-50 relative">
                                @if($doc->foto_profil)
                                    <img src="{{ asset('storage/' . $doc->foto_profil) }}" alt="{{ $doc->nama_lengkap }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-200 bg-slate-50">
                                        <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                                    </div>
                                @endif
                                <!-- Badge -->
                                <div class="absolute bottom-6 left-6 right-6">
                                    <div class="bg-white/90 backdrop-blur-md px-4 py-3 rounded-[14px] shadow-sm border border-white/50 text-center">
                                        <p class="text-[10px] font-black text-[#21a698] uppercase tracking-[0.2em] mb-0.5">Spesialisasi</p>
                                        <p class="text-sm font-bold text-slate-900">{{ $doc->spesialisasi }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center px-4">
                        <h3 class="text-2xl font-black text-slate-900 mb-2 group-hover:text-[#21a698] transition-colors">
                            {{ $doc->nama_lengkap }}
                        </h3>
                        <p class="text-slate-500 text-sm leading-relaxed mb-6">
                            Berkomitmen memberikan pelayanan medis prima dengan pendekatan yang ramah dan komunikatif kepada setiap pasien.
                        </p>
                        
                        <div class="flex justify-center">
                            <a href="{{ route('jadwal') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-slate-50 text-slate-700 font-bold rounded-[14px] border border-slate-100 shadow-neomorph-sm hover:shadow-neomorph hover:bg-white transition-all press-active focus-ring-teal cursor-pointer">
                                <span>Lihat Jadwal Praktik</span>
                                <svg class="w-4 h-4 text-[#21a698]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full py-24 text-center bg-slate-50 rounded-[14px] border border-dashed border-slate-200">
                    <div class="w-20 h-20 bg-white rounded-[14px] shadow-neomorph mx-auto mb-6 flex items-center justify-center text-slate-300">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900">Data Dokter Belum Tersedia</h3>
                    <p class="text-slate-500 mt-2">Kami sedang memperbarui informasi tenaga medis kami.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Professional Standards -->
    <section class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-[14px] p-12 shadow-neomorph border border-white">
                <div class="grid md:grid-cols-3 gap-12">
                    <div class="text-center">
                        <div class="text-[#21a698] mb-4 flex justify-center">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <h4 class="font-bold text-slate-900 mb-2">Terakreditasi</h4>
                        <p class="text-xs text-slate-500 leading-relaxed">Seluruh tim dokter kami memiliki sertifikasi resmi dan terdaftar di KKI.</p>
                    </div>
                    <div class="text-center">
                        <div class="text-[#ff7512] mb-4 flex justify-center">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </div>
                        <h4 class="font-bold text-slate-900 mb-2">Pelayanan Ramah</h4>
                        <p class="text-xs text-slate-500 leading-relaxed">Kami mengutamakan empati dan komunikasi yang baik kepada setiap pasien.</p>
                    </div>
                    <div class="text-center">
                        <div class="text-[#21a698] mb-4 flex justify-center">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <h4 class="font-bold text-slate-900 mb-2">Respons Cepat</h4>
                        <p class="text-xs text-slate-500 leading-relaxed">Penanganan medis yang tanggap dan efisien untuk pemulihan optimal.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
