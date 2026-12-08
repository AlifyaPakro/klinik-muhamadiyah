@extends('layouts.app')

@section('title', 'Ulasan & Testimoni')

@section('content')
    <!-- Header Section -->
    <section class="relative overflow-hidden bg-white py-16 md:py-24 border-b border-slate-100">
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-[#21a698]/5 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-[#ff7512]/5 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="max-w-3xl">
                <h1 class="text-4xl md:text-6xl font-black text-slate-900 leading-tight mb-6">
                    Ulasan & <span class="text-[#ff7512]">Testimoni</span>
                </h1>
                <p class="text-lg text-slate-600 leading-relaxed max-w-xl">
                    Masukan Anda sangat berharga bagi kami untuk terus meningkatkan kualitas pelayanan kesehatan bagi
                    seluruh masyarakat.
                </p>
            </div>
        </div>
    </section>

    <section class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-16">
                <!-- Form Section -->
                <div class="lg:col-span-5">
                    <div class="sticky top-32">
                        <div class="bg-white p-10 rounded-[14px] shadow-neomorph-lg border border-white">
                            <h2 class="text-3xl font-black text-slate-900 mb-8">Berikan Masukan</h2>

                            @if (session('success'))
                                <div
                                    class="mb-6 p-5 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-[14px] text-sm font-bold flex items-center gap-3">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    {{ session('success') }}
                                </div>
                            @endif

                            <form action="{{ route('ulasan.store') }}" method="POST" class="space-y-6">
                                @csrf
                                <div>
                                    <label
                                        class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 px-1">Nama
                                        Lengkap</label>
                                    <input type="text" name="nama"
                                        class="w-full px-6 py-4 rounded-[14px] bg-slate-50 border border-transparent focus:bg-white focus:border-[#21a698]/30 focus:ring-4 focus:ring-[#21a698]/5 outline-none transition-all font-bold text-slate-700"
                                        placeholder="Nama Anda" required>
                                </div>

                                <div>
                                    <label
                                        class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 px-1">Alamat
                                        Email</label>
                                    <input type="email" name="email"
                                        class="w-full px-6 py-4 rounded-[14px] bg-slate-50 border border-transparent focus:bg-white focus:border-[#21a698]/30 focus:ring-4 focus:ring-[#21a698]/5 outline-none transition-all font-bold text-slate-700"
                                        placeholder="email@contoh.com" required>
                                </div>

                                <div x-data="{ rating: 5 }">
                                    <label
                                        class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 px-1">Tingkat
                                        Kepuasan</label>
                                    <div class="grid grid-cols-5 gap-2">
                                        @foreach ([1, 2, 3, 4, 5] as $r)
                                            <button type="button" @click="rating = {{ $r }}"
                                                :class="rating >= {{ $r }} ?
                                                    'bg-amber-100 text-amber-600 border-amber-200' :
                                                    'bg-slate-50 text-slate-300 border-transparent'"
                                                class="py-3 rounded-[14px] border font-black transition-all text-lg">
                                                {{ $r }}
                                            </button>
                                        @endforeach
                                    </div>
                                    <input type="hidden" name="rating" :value="rating">
                                </div>

                                <div>
                                    <label
                                        class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 px-1">Ulasan
                                        Anda</label>
                                    <textarea name="komentar" rows="4"
                                        class="w-full px-6 py-4 rounded-[14px] bg-slate-50 border border-transparent focus:bg-white focus:border-[#21a698]/30 focus:ring-4 focus:ring-[#21a698]/5 outline-none transition-all font-bold text-slate-700 resize-none"
                                        placeholder="Tuliskan pengalaman Anda melayani kami..." required></textarea>
                                </div>

                                <button type="submit"
                                    class="w-full py-5 bg-slate-900 text-white font-black rounded-[14px] shadow-lg hover:bg-slate-800 press-active transition-all flex items-center justify-center gap-3">
                                    <span>Kirim Testimoni</span>
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Feed Section -->
                <div class="lg:col-span-7">
                    <div class="flex flex-wrap items-center justify-between gap-6 mb-12">
                        <h2 class="text-3xl font-black text-slate-900">Apa Kata Mereka?</h2>
                        <div
                            class="flex items-center gap-4 bg-white px-6 py-3 rounded-[14px] shadow-neomorph border border-white">
                            <div class="flex text-amber-400 gap-0.5">
                                @for ($i = 0; $i < 5; $i++)
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                @endfor
                            </div>
                            <div class="h-6 w-px bg-slate-100"></div>
                            <p class="text-lg font-black text-slate-900">{{ number_format($avg, 1) }} <span
                                    class="text-xs text-slate-400 font-bold uppercase ml-1">Rating</span></p>
                        </div>
                    </div>

                    <div class="grid gap-8">
                        @forelse($comments as $c)
                            <div
                                class="bg-white p-8 rounded-[14px] shadow-neomorph border border-white group hover:-translate-y-1 transition-all duration-300">
                                <div class="flex justify-between items-start mb-6">
                                    <div class="flex items-center gap-4">
                                        <div
                                            class="w-12 h-12 bg-teal-50 rounded-[14px] flex items-center justify-center text-[#21a698] font-black shadow-neomorph-sm border border-white">
                                            {{ substr($c->nama_lengkap, 0, 1) }}
                                        </div>
                                        <div>
                                            <h4 class="font-black text-slate-900 leading-none">{{ $c->nama_lengkap }}</h4>
                                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-2">
                                                {{ $c->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    <div class="flex text-amber-400 gap-0.5">
                                        @for ($i = 0; $i < $c->rating; $i++)
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                        @endfor
                                    </div>
                                </div>
                                <p class="text-slate-600 leading-relaxed font-bold italic">
                                    "{{ $c->isi_komentar }}"
                                </p>
                            </div>
                        @empty
                            <div class="py-24 text-center bg-white rounded-[14px] border border-dashed border-slate-200">
                                <div
                                    class="w-20 h-20 bg-slate-50 rounded-[14px] shadow-neomorph mx-auto mb-6 flex items-center justify-center text-slate-300">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-slate-900">Belum Ada Ulasan</h3>
                                <p class="text-slate-500 mt-2">Jadilah yang pertama berbagi pengalaman Anda di klinik kami.
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
