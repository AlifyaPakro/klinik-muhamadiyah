@extends('layouts.app')

@section('title', 'Profil Klinik')

@section('content')
    <!-- Header Section -->
    <section class="relative overflow-hidden bg-slate-50 py-16 md:py-24 border-b border-slate-100">
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-[#21a698]/5 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-[#ff7512]/5 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="max-w-3xl mx-auto text-center clinic-reveal">
                <h1 class="text-4xl md:text-6xl font-black text-slate-900 leading-tight mb-6 text-mask-reveal">
                    Profil <span class="text-[#21a698]">Lembaga</span>
                </h1>
                <p class="text-lg text-slate-600 leading-relaxed mb-8">
                    Menelusuri jejak pengabdian, nilai-nilai kemanusiaan, dan komitmen kami dalam melayani kesehatan
                    masyarakat Ende.
                </p>
                <div class="flex items-center justify-center gap-3">
                    <div class="w-16 h-1.5 bg-[#21a698] rounded-full"></div>
                    <div class="w-8 h-1.5 bg-[#ff7512] rounded-full"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Detailed About Section -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="relative order-2 lg:order-1 clinic-reveal">
                    <div
                        class="relative z-10 p-4 bg-white rounded-[14px] shadow-neomorph-lg border border-slate-50 clinic-float-slow">
                        <div class="rounded-[14px] overflow-hidden aspect-[4/3] relative">
                            <img src="{{ asset('img/foto-klinik.jpg') }}" alt="Klinik"
                                class="w-full h-full object-cover parallax-img scale-125">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent"></div>
                            <div class="absolute bottom-8 left-8 text-white">
                                <p class="text-xs font-bold uppercase tracking-widest text-teal-400 mb-2">Gedung Utama</p>
                                <h3 class="text-2xl font-black">Klinik Muhammadiyah Ende</h3>
                            </div>
                        </div>
                    </div>
                    <div class="absolute -bottom-6 -right-6 w-32 h-32 bg-orange-100/50 rounded-full blur-2xl"></div>
                </div>

                <div class="order-1 lg:order-2 clinic-reveal">
                    <h2 class="text-3xl md:text-5xl font-black text-slate-900 mb-8 leading-tight">
                        Dedikasi <span class="text-[#ff7512]">Al-Ma'un</span> untuk Kesehatan Bangsa
                    </h2>
                    <p class="text-lg text-slate-600 mb-6 leading-relaxed">
                        Klinik Muhammadiyah Ende adalah wujud nyata dari pilar kesehatan Muhammadiyah. Kami lahir dari
                        semangat menolong sesama, memberikan akses medis yang merata, dan menjunjung tinggi martabat setiap
                        pasien.
                    </p>
                    <p class="text-slate-600 mb-10 leading-relaxed">
                        Sejak awal berdiri, kami terus bertransformasi menjadi pusat kesehatan yang modern namun tetap
                        mempertahankan nilai-nilai ketulusan dan keramahan khas Islami.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Visi Misi Cards -->
    <section class="py-24 bg-slate-50 border-y border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12">
                <div
                    class="bg-gradient-to-br from-[#21a698] to-[#188075] p-12 rounded-[14px] text-white shadow-neomorph-lg relative overflow-hidden group clinic-reveal">
                    <div
                        class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16 group-hover:scale-150 transition-transform duration-700">
                    </div>
                    <span
                        class="inline-block px-4 py-1 bg-white/20 rounded-full text-[10px] font-bold uppercase tracking-[0.2em] mb-6">Visi
                        Kami</span>
                    <h3 class="text-3xl md:text-5xl font-black leading-tight italic">
                        "Menjadi Pusat Pelayanan Kesehatan yang Unggul, Profesional, dan Islami"
                    </h3>
                </div>

                <div class="bg-white p-12 rounded-[14px] shadow-neomorph border border-white clinic-reveal">
                    <span
                        class="inline-block px-4 py-1 bg-slate-100 text-slate-400 rounded-full text-[10px] font-bold uppercase tracking-[0.2em] mb-8">Misi
                        Strategis</span>
                    <ul class="space-y-8">
                        <li class="flex gap-6 group clinic-reveal" style="transition-delay: 100ms">
                            <div
                                class="w-12 h-12 bg-teal-50 rounded-[14px] flex items-center justify-center text-[#21a698] font-black shrink-0 group-hover:bg-[#21a698] group-hover:text-white transition-all">
                                01</div>
                            <p class="text-slate-600 font-bold pt-1 leading-relaxed">Memberikan pelayanan kesehatan bermutu
                                tinggi dengan mengutamakan keselamatan pasien.</p>
                        </li>
                        <li class="flex gap-6 group clinic-reveal" style="transition-delay: 200ms">
                            <div
                                class="w-12 h-12 bg-orange-50 rounded-[14px] flex items-center justify-center text-[#ff7512] font-black shrink-0 group-hover:bg-[#ff7512] group-hover:text-white transition-all">
                                02</div>
                            <p class="text-slate-600 font-bold pt-1 leading-relaxed">Mengelola klinik secara profesional dan
                                akuntabel sesuai standar manajemen modern.</p>
                        </li>
                        <li class="flex gap-6 group clinic-reveal" style="transition-delay: 300ms">
                            <div
                                class="w-12 h-12 bg-teal-50 rounded-[14px] flex items-center justify-center text-[#21a698] font-black shrink-0 group-hover:bg-[#21a698] group-hover:text-white transition-all">
                                03</div>
                            <p class="text-slate-600 font-bold pt-1 leading-relaxed">Menanamkan nilai-nilai Al-Islam dan
                                Kemuhammadiyahan dalam setiap aspek pelayanan.</p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection
