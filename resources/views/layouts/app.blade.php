<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Klinik Muhammadiyah Ende')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('img/LOGO.png') }}">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Inter', sans-serif; }
        .bg-teal-primary { background-color: #21a698; }
        .text-teal-primary { color: #21a698; }
        .bg-orange-accent { background-color: #ff7512; }
        .text-orange-accent { color: #ff7512; }
        .border-teal-primary { border-color: #21a698; }
    </style>
</head>
<body class="bg-white text-slate-900" x-data="{ open: false }">
    <nav class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 cursor-pointer">
                        <img src="{{ asset('img/Klinik_Utama_Rawat_Inap- Tanpa Background.png') }}" alt="Logo" class="h-10 w-auto">
                    </a>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-teal-primary font-bold' : 'text-slate-600 hover:text-teal-primary' }} transition cursor-pointer">Beranda</a>
                    <a href="{{ route('profil') }}" class="{{ request()->routeIs('profil') ? 'text-teal-primary font-bold' : 'text-slate-600 hover:text-teal-primary' }} transition cursor-pointer">Profil</a>
                    <a href="{{ route('dokter') }}" class="{{ request()->routeIs('dokter') ? 'text-teal-primary font-bold' : 'text-slate-600 hover:text-teal-primary' }} transition cursor-pointer">Dokter</a>
                    <a href="{{ route('jadwal') }}" class="{{ request()->routeIs('jadwal') ? 'text-teal-primary font-bold' : 'text-slate-600 hover:text-teal-primary' }} transition cursor-pointer">Jadwal</a>
                    <a href="{{ route('fasilitas') }}" class="{{ request()->routeIs('fasilitas') ? 'text-teal-primary font-bold' : 'text-slate-600 hover:text-teal-primary' }} transition cursor-pointer">Fasilitas</a>
                    <a href="{{ route('ulasan') }}" class="{{ request()->routeIs('ulasan') ? 'text-teal-primary font-bold' : 'text-slate-600 hover:text-teal-primary' }} transition cursor-pointer">Ulasan</a>
                </div>
                <div class="md:hidden">
                    <button @click="open = !open" type="button" class="text-slate-600 p-2 focus:outline-none" aria-label="Toggle Menu">
                        <svg class="h-8 w-8" x-show="!open" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" /></svg>
                        <svg class="h-8 w-8" x-show="open" x-cloak fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
            </div>
        </div>
        <div x-show="open" x-cloak @click.away="open = false" class="md:hidden bg-white border-b border-slate-100 py-4 px-4 space-y-2">
            <a href="{{ route('home') }}" class="block px-4 py-2 rounded-lg {{ request()->routeIs('home') ? 'bg-teal-50 text-teal-primary font-bold' : 'text-slate-600' }} cursor-pointer">Beranda</a>
            <a href="{{ route('profil') }}" class="block px-4 py-2 rounded-lg {{ request()->routeIs('profil') ? 'bg-teal-50 text-teal-primary font-bold' : 'text-slate-600' }} cursor-pointer">Profil</a>
            <a href="{{ route('dokter') }}" class="block px-4 py-2 rounded-lg {{ request()->routeIs('dokter') ? 'bg-teal-50 text-teal-primary font-bold' : 'text-slate-600' }} cursor-pointer">Dokter</a>
            <a href="{{ route('jadwal') }}" class="block px-4 py-2 rounded-lg {{ request()->routeIs('jadwal') ? 'bg-teal-50 text-teal-primary font-bold' : 'text-slate-600' }} cursor-pointer">Jadwal</a>
            <a href="{{ route('fasilitas') }}" class="block px-4 py-2 rounded-lg {{ request()->routeIs('fasilitas') ? 'bg-teal-50 text-teal-primary font-bold' : 'text-slate-600' }} cursor-pointer">Fasilitas</a>
            <a href="{{ route('ulasan') }}" class="block px-4 py-2 rounded-lg {{ request()->routeIs('ulasan') ? 'bg-teal-50 text-teal-primary font-bold' : 'text-slate-600' }} cursor-pointer">Ulasan</a>
        </div>
    </nav>

    <main>@yield('content')</main>

    <footer class="bg-slate-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-12">
                <div class="col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <img src="{{ asset('img/Klinik_Utama_Rawat_Inap- Tanpa Background.png') }}" alt="Logo" class="h-12 w-auto">
                    </div>
                    <p class="text-slate-400 max-w-sm leading-relaxed">
                        Melayani dengan sepenuh hati, berlandaskan profesionalisme dan nilai-nilai Al-Islam Kemuhammadiyahan.
                    </p>
                </div>
                <div>
                    <h4 class="font-bold mb-6">Navigasi</h4>
                    <ul class="space-y-3 text-slate-400 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-white cursor-pointer">Beranda</a></li>
                        <li><a href="{{ route('jadwal') }}" class="hover:text-white cursor-pointer">Jadwal Dokter</a></li>
                        <li><a href="{{ route('fasilitas') }}" class="hover:text-white cursor-pointer">Fasilitas</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-6">Kontak</h4>
                    <p class="text-slate-400 text-sm mb-2">Jl. Gatot Subroto, Ende, NTT</p>
                    <p class="text-teal-primary font-bold">info@klinikmuende.com</p>
                </div>
            </div>
            <div class="mt-16 pt-8 border-t border-slate-800 flex flex-col md:flex-row justify-between items-center gap-4 text-slate-500 text-xs">
                <div>&copy; {{ date('Y') }}</div>
                <div>
                    <a href="{{ route('login') }}" class="hover:text-slate-300 transition underline underline-offset-4 cursor-pointer">Login Petugas</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>