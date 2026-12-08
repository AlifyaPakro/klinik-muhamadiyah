@extends('layouts.app')

@section('title', 'Fasilitas')

@section('content')
    <!-- Header Section -->
    <section class="relative overflow-hidden bg-slate-50 py-16 md:py-24 border-b border-slate-100 clinic-reveal">
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-[#21a698]/5 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-[#ff7512]/5 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center max-w-3xl mx-auto">
                <h1 class="text-4xl md:text-6xl font-black text-slate-900 leading-tight mb-6">
                    Fasilitas <span class="text-[#21a698]">Modern</span>
                </h1>
                <p class="text-lg text-slate-600">
                    Kami menyediakan infrastruktur medis terkini untuk memastikan setiap proses pengobatan Anda berjalan
                    nyaman, aman, dan presisi.
                </p>
            </div>
        </div>
    </section>

    <!-- Facilities Grid -->
    <section class="py-24 bg-white clinic-reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">
                @forelse($facilities as $f)
                    <div
                        class="group bg-white rounded-[14px] shadow-neomorph border border-white hover:border-[#21a698]/20 transition-all duration-500 overflow-hidden hover:-translate-y-2">
                        <!-- Image -->
                        <div class="aspect-[4/3] relative overflow-hidden bg-slate-100">
                            @if ($f->media_gambar)
                                <img src="{{ asset('storage/' . $f->media_gambar) }}" alt="{{ $f->nama_fasilitas }}"
                                    class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-300">
                                    <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                            @endif
                            <div class="absolute top-4 left-4">
                                <span
                                    class="bg-white/90 backdrop-blur px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest text-[#14786e] border border-white/50">Tersedia</span>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-8">
                            <h3
                                class="text-2xl font-black text-slate-900 mb-3 group-hover:text-[#21a698] transition-colors">
                                {{ $f->nama_fasilitas }}
                            </h3>
                            <p class="text-sm text-slate-500 leading-relaxed min-h-[4em]">
                                {{ $f->keterangan ?? 'Fasilitas premium dengan standar sterilisasi tinggi untuk kenyamanan dan keamanan pasien.' }}
                            </p>
                            <div class="mt-8 pt-6 border-t border-slate-100">
                                <div
                                    class="flex items-center gap-2 text-[#21a698] font-bold text-xs uppercase tracking-widest">
                                    <span>Selengkapnya</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div
                        class="col-span-full text-center py-24 bg-slate-50 rounded-[14px] border border-dashed border-slate-200">
                        <div
                            class="w-20 h-20 bg-white rounded-[14px] shadow-neomorph mx-auto mb-6 flex items-center justify-center text-slate-300">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900">Fasilitas Belum Tersedia</h3>
                        <p class="text-slate-500 mt-2">Data fasilitas saat ini sedang diperbarui oleh tim admin.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Highlight CTA -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-slate-900 rounded-[14px] p-12 text-center text-white shadow-neomorph-lg">
                <h2 class="text-3xl font-black mb-6">Butuh Penjelasan Fasilitas Lebih Lanjut?</h2>
                <a href="tel:08123456789"
                    class="inline-flex items-center gap-3 px-8 py-4 bg-[#21a698] hover:bg-[#188075] text-white font-black rounded-[14px] transition-all press-active">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    Hubungi Admin
                </a>
            </div>
        </div>
    </section>
@endsection
