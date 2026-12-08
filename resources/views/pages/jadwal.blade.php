@extends('layouts.app')

@section('title', 'Jadwal Dokter')

@section('content')
    <!-- Header Section -->
    <section class="relative overflow-hidden bg-white py-16 md:py-24 border-b border-slate-100">
        <!-- Background Decor -->
        <div class="absolute top-0 right-0 w-1/3 h-full bg-[#21a698]/5 blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-1/4 h-1/2 bg-[#ff7512]/5 blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="max-w-3xl">

                <h1 class="text-4xl md:text-6xl font-black text-slate-900 leading-tight mb-6">
                    Jadwal Praktik <span class="text-[#21a698]">Dokter</span>
                </h1>

                <p class="text-lg text-slate-600 leading-relaxed max-w-xl">
                    Temukan waktu yang tepat untuk konsultasi kesehatan Anda. Jadwal di bawah ini diperbarui secara berkala
                    untuk memastikan kenyamanan kunjungan Anda.
                </p>
            </div>
        </div>
    </section>

    <!-- Schedule Section -->
    <section class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Filter/Quick Info -->
            <div class="flex flex-wrap items-center justify-between gap-6 mb-12">
                <div class="flex items-center gap-4 bg-white px-6 py-3 rounded-[14px] shadow-neomorph border border-white">
                    <div class="w-10 h-10 bg-teal-50 rounded-[14px] flex items-center justify-center text-[#21a698]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Update Terakhir</p>
                        <p class="text-sm font-bold text-slate-900">{{ date('d M Y') }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 text-sm text-slate-500 italic">
                    <svg class="w-5 h-5 text-[#ff7512]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Jadwal dapat berubah sewaktu-waktu tergantung kondisi darurat medis.
                </div>
            </div>

            <!-- Schedule Card -->
            <div class="bg-white rounded-[14px] shadow-neomorph-lg border border-white overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-900 text-white">
                                <th class="px-8 py-6 text-xs font-black uppercase tracking-[0.2em]">Profil Dokter</th>
                                <th class="px-8 py-6 text-xs font-black uppercase tracking-[0.2em]">Spesialisasi</th>
                                <th class="px-8 py-6 text-xs font-black uppercase tracking-[0.2em]">Waktu Praktik</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($doctors as $doc)
                                @if ($doc->schedules->isNotEmpty())
                                    <tr class="hover:bg-slate-50/80 transition-colors group">
                                        <td class="px-8 py-8">
                                            <div class="flex items-center gap-4">
                                                <div
                                                    class="w-12 h-12 rounded-[14px] overflow-hidden bg-slate-100 shadow-neomorph-sm border border-white shrink-0">
                                                    @if ($doc->foto_profil)
                                                        <img src="{{ asset('storage/' . $doc->foto_profil) }}"
                                                            alt="Dr" class="w-full h-full object-cover">
                                                    @else
                                                        <div
                                                            class="w-full h-full flex items-center justify-center text-slate-300">
                                                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd"
                                                                    d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                                                    clip-rule="evenodd" />
                                                            </svg>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div
                                                    class="font-black text-lg text-slate-900 group-hover:text-[#21a698] transition-colors">
                                                    {{ $doc->nama_lengkap }}
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-8">
                                            <span
                                                class="inline-block px-4 py-1.5 bg-teal-50 text-[#21a698] text-xs font-black rounded-[14px] border border-[#21a698]/10 uppercase tracking-wider">
                                                {{ $doc->spesialisasi }}
                                            </span>
                                        </td>
                                        <td class="px-8 py-8">
                                            <div class="grid grid-cols-1 gap-4">
                                                @foreach ($doc->schedules as $schedule)
                                                    <div class="flex items-center gap-3">
                                                        <div
                                                            class="w-20 px-2 py-1 bg-slate-100 text-slate-500 text-[10px] font-black rounded-lg text-center uppercase tracking-widest border border-slate-200">
                                                            {{ $schedule->hari }}
                                                        </div>
                                                        <div class="text-sm font-bold text-slate-700">
                                                            {{ $schedule->jam_mulai }} <span class="text-slate-300">—</span>
                                                            {{ $schedule->jam_selesai }}
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="3" class="px-8 py-24 text-center">
                                        <div
                                            class="w-20 h-20 bg-slate-50 rounded-[14px] shadow-neomorph mx-auto mb-6 flex items-center justify-center text-slate-300">
                                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <h3 class="text-xl font-bold text-slate-900">Jadwal Belum Tersedia</h3>
                                        <p class="text-slate-500 mt-2">Silakan hubungi admin kami untuk informasi lebih
                                            lanjut.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- Appointment Banner -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div
                class="bg-gradient-to-br from-[#ff7512] to-[#e86205] p-12 rounded-[14px] shadow-neomorph-lg text-white flex flex-col md:flex-row items-center justify-between gap-8 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32"></div>

                <div class="relative z-10 text-center md:text-left">
                    <h2 class="text-3xl md:text-4xl font-black mb-4">Ingin Buat Janji?</h2>
                    <p class="text-orange-50 text-lg opacity-90 max-w-md">Pastikan Anda datang 15 menit sebelum jam praktik
                        dimulai untuk proses administrasi.</p>
                </div>

                <div class="relative z-10">
                    <a href="tel:08123456789"
                        class="px-10 py-5 bg-white text-[#ff7512] font-black rounded-[14px] shadow-xl press-active flex items-center gap-3 transition-transform hover:scale-105">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        Hubungi Pendaftaran
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
