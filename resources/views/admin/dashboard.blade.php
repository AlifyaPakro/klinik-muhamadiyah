<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Klinik Muhammadiyah Ende</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:wght@400;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Atkinson Hyperlegible', sans-serif; }
        .bg-teal-primary { background-color: #21a698; }
        .text-teal-primary { color: #21a698; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900" x-data="{ tab: localStorage.getItem('adminTab') || 'poster' }" x-init="$watch('tab', value => localStorage.setItem('adminTab', value))">
    <!-- Top Nav -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-50 shadow-neomorph-sm">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-[#21a698] rounded-[14px] flex items-center justify-center text-white font-black shadow-lg">AD</div>
                <span class="text-xl font-black text-slate-900 tracking-tight">Admin<span class="text-[#21a698]">Panel</span></span>
            </div>
            <div class="flex items-center gap-6">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-slate-900">{{ auth()->user()->nama_lengkap ?? auth()->user()->name }}</p>
                    <p class="text-[10px] uppercase tracking-widest text-[#ff7512] font-black">Role: {{ auth()->user()->role }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="px-5 py-2.5 bg-slate-900 text-white text-xs font-bold rounded-[14px] shadow-lg press-active hover:bg-slate-800 transition-all cursor-pointer">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-6 py-10">
        @if(session('success'))
            <div class="mb-8 p-5 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-[14px] text-sm font-bold shadow-neomorph-sm flex items-center gap-3">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-8 p-5 bg-rose-50 border border-rose-100 text-rose-700 rounded-[14px] text-sm font-bold shadow-neomorph-sm">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Tabs -->
        <div class="flex gap-3 border-b border-slate-200 mb-10 overflow-x-auto pb-4">
            <button @click="tab = 'poster'" :class="tab === 'poster' ? 'bg-[#21a698] text-white shadow-lg' : 'bg-white text-slate-400 border border-slate-200'" class="px-6 py-3 rounded-[14px] font-black text-sm transition-all cursor-pointer press-active whitespace-nowrap">Management Carousel</button>
            <button @click="tab = 'dokter'" :class="tab === 'dokter' ? 'bg-[#21a698] text-white shadow-lg' : 'bg-white text-slate-400 border border-slate-200'" class="px-6 py-3 rounded-[14px] font-black text-sm transition-all cursor-pointer press-active whitespace-nowrap">Data Dokter & Jadwal</button>
            <button @click="tab = 'fasilitas'" :class="tab === 'fasilitas' ? 'bg-[#21a698] text-white shadow-lg' : 'bg-white text-slate-400 border border-slate-200'" class="px-6 py-3 rounded-[14px] font-black text-sm transition-all cursor-pointer press-active whitespace-nowrap">Data Fasilitas</button>
            <button @click="tab = 'ulasan'" :class="tab === 'ulasan' ? 'bg-[#21a698] text-white shadow-lg' : 'bg-white text-slate-400 border border-slate-200'" class="px-6 py-3 rounded-[14px] font-black text-sm transition-all cursor-pointer press-active whitespace-nowrap">Ulasan & Balasan</button>
            <button @click="tab = 'logs'" :class="tab === 'logs' ? 'bg-[#21a698] text-white shadow-lg' : 'bg-white text-slate-400 border border-slate-200'" class="px-6 py-3 rounded-[14px] font-black text-sm transition-all cursor-pointer press-active whitespace-nowrap">Audit Trail / Logs</button>
        </div>

        <!-- Section 1: Carousel Poster -->
        <div x-show="tab === 'poster'" x-cloak>
            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Form Tambah -->
                <div class="bg-white p-8 rounded-[14px] border border-white shadow-neomorph h-fit">
                    <h3 class="text-xl font-black text-slate-900 mb-6">Tambah Poster Baru</h3>
                    <form action="{{ route('admin.poster.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5" x-data="{ imgPreview: null }">
                        @csrf
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-1">Judul Poster</label>
                            <input type="text" name="judul" class="w-full px-5 py-3 text-sm border border-slate-100 bg-slate-50 rounded-[14px] focus:bg-white focus:ring-4 focus:ring-[#21a698]/5 focus:border-[#21a698]/30 outline-none transition-all font-bold" required>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-1">Deskripsi Singkat</label>
                            <textarea name="deskripsi_singkat" rows="3" class="w-full px-5 py-3 text-sm border border-slate-100 bg-slate-50 rounded-[14px] focus:bg-white focus:ring-4 focus:ring-[#21a698]/5 focus:border-[#21a698]/30 outline-none transition-all font-bold resize-none"></textarea>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-1">Gambar (Max 2MB)</label>
                            <div class="p-4 border-2 border-dashed border-slate-200 rounded-[14px] text-center bg-slate-50">
                                <input type="file" name="file_gambar" accept="image/*" @change="imgPreview = URL.createObjectURL($event.target.files[0])" class="hidden" id="file_poster" required>
                                <label for="file_poster" class="cursor-pointer text-xs font-bold text-[#21a698] hover:underline">Pilih Gambar</label>
                                <template x-if="imgPreview">
                                    <img :src="imgPreview" class="mt-4 h-32 w-full object-cover rounded-[14px] border border-white shadow-sm">
                                </template>
                            </div>
                        </div>
                        <label class="flex items-center gap-3 p-3 bg-slate-50 rounded-[14px] cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" checked class="w-5 h-5 rounded-lg border-slate-300 text-[#21a698] focus:ring-[#21a698]">
                            <span class="text-xs font-bold text-slate-600">Tampilkan di Beranda</span>
                        </label>
                        <button class="w-full cursor-pointer py-4 bg-teal-primary text-white font-black rounded-[14px] shadow-neomorph-lg press-active transition hover:bg-[#1c8d81]">Upload Poster</button>
                    </form>
                </div>

                <!-- List Table -->
                <div class="lg:col-span-2 bg-white rounded-[14px] border border-white shadow-neomorph overflow-hidden">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 border-b border-slate-100">
                            <tr>
                                <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Gambar</th>
                                <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Judul</th>
                                <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                                <th class="p-6 text-right text-[10px] font-black text-slate-400 uppercase tracking-widest">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($posters as $p)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="p-6">
                                    <img src="{{ asset('storage/' . $p->file_gambar) }}" class="w-20 h-12 object-cover rounded-[14px] border border-white shadow-sm">
                                </td>
                                <td class="p-6 font-bold text-slate-900">{{ $p->judul }}</td>
                                <td class="p-6">
                                    <span class="px-3 py-1 text-[10px] font-black uppercase tracking-wider rounded-full {{ $p->is_active ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-400' }}">
                                        {{ $p->is_active ? 'Aktif' : 'Non-aktif' }}
                                    </span>
                                </td>
                                <td class="p-6 text-right">
                                    <form action="{{ route('admin.poster.destroy', $p->id_poster) }}" method="POST" onsubmit="return confirm('Hapus poster ini?')">
                                        @csrf @method('DELETE')
                                        <button class="text-xs font-black text-rose-500 hover:underline cursor-pointer">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="p-20 text-center">
                                    <p class="text-slate-400 font-bold">Tidak ada Poster</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Section 2: Data Dokter -->
        <div x-show="tab === 'dokter'" x-cloak>
            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Form Dokter -->
                <div class="bg-white p-8 rounded-[14px] border border-white shadow-neomorph h-fit">
                    <h3 class="text-xl font-black text-slate-900 mb-6">Tambah Dokter</h3>
                    <form action="{{ route('admin.doctor.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4" x-data="{ docPreview: null }">
                        @csrf
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-1">Nama & Gelar</label>
                            <input type="text" name="nama_lengkap" class="w-full px-5 py-3 text-sm border border-slate-100 bg-slate-50 rounded-[14px] focus:bg-white focus:ring-4 focus:ring-[#21a698]/5 focus:border-[#21a698]/30 outline-none transition-all font-bold" placeholder="dr. Ahmad, Sp.PD" required>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-1">Spesialisasi</label>
                            <input type="text" name="spesialisasi" class="w-full px-5 py-3 text-sm border border-slate-100 bg-slate-50 rounded-[14px] focus:bg-white focus:ring-4 focus:ring-[#21a698]/5 focus:border-[#21a698]/30 outline-none transition-all font-bold" placeholder="Penyakit Dalam" required>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-1">Foto Profil</label>
                            <div class="p-4 border-2 border-dashed border-slate-200 rounded-[14px] text-center bg-slate-50">
                                <input type="file" name="foto_profil" accept="image/*" @change="docPreview = URL.createObjectURL($event.target.files[0])" class="hidden" id="file_doctor">
                                <label for="file_doctor" class="cursor-pointer text-xs font-bold text-[#21a698] hover:underline">Pilih Foto</label>
                                <template x-if="docPreview">
                                    <img :src="docPreview" class="mt-4 h-24 w-24 mx-auto object-cover rounded-full border border-white shadow-sm">
                                </template>
                            </div>
                        </div>
                        <div class="p-5 bg-slate-50 rounded-[14px] border border-slate-100">
                            <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Jadwal Praktik</h4>
                            <div class="space-y-3">
                                <select name="hari" class="w-full px-4 py-2 text-sm border-none bg-white rounded-[14px] font-bold focus:ring-2 focus:ring-[#21a698]/10 outline-none">
                                    <option value="senin">Senin</option><option value="selasa">Selasa</option><option value="rabu">Rabu</option><option value="kamis">Kamis</option><option value="jumat">Jumat</option><option value="sabtu">Sabtu</option><option value="minggu">Minggu</option>
                                </select>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="time" name="jam_mulai" class="w-full px-4 py-2 text-xs border-none bg-white rounded-[14px] font-bold">
                                    <input type="time" name="jam_selesai" class="w-full px-4 py-2 text-xs border-none bg-white rounded-[14px] font-bold">
                                </div>
                            </div>
                        </div>
                        <button class="w-full cursor-pointer py-4 bg-teal-primary text-white font-black rounded-[14px] shadow-neomorph-lg press-active transition hover:bg-[#1c8d81]">Simpan Dokter</button>
                    </form>
                </div>

                <!-- List Dokter -->
                <div class="lg:col-span-2 bg-white rounded-[14px] border border-white shadow-neomorph overflow-hidden" x-data="{ editDoctor: null }">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 border-b border-slate-100">
                            <tr>
                                <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Dokter</th>
                                <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Spesialisasi</th>
                                <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Jadwal</th>
                                <th class="p-6 text-right text-[10px] font-black text-slate-400 uppercase tracking-widest">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($doctors as $d)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="p-6 font-bold text-slate-900">{{ $d->nama_lengkap }}</td>
                                <td class="p-6"><span class="px-3 py-1 bg-teal-50 text-[#21a698] rounded-full text-[10px] font-black">{{ $d->spesialisasi }}</span></td>
                                <td class="p-6 text-[10px] font-bold text-slate-500 space-y-1">
                                    @foreach($d->schedules as $s)
                                        <div class="bg-slate-50 px-2 py-0.5 rounded">{{ ucfirst($s->hari) }}: {{ $s->jam_mulai }} - {{ $s->jam_selesai }}</div>
                                    @endforeach
                                </td>
                                <td class="p-6 text-right">
                                    <div class="flex items-center justify-end gap-4">
                                        <button type="button" @click="editDoctor = editDoctor === '{{ $d->id_dokter }}' ? null : '{{ $d->id_dokter }}'" class="text-xs font-black text-[#21a698] hover:underline cursor-pointer">Edit</button>
                                        <form action="{{ route('admin.doctor.destroy', $d->id_dokter) }}" method="POST" onsubmit="return confirm('Hapus data dokter?')">
                                            @csrf @method('DELETE')
                                            <button class="text-xs font-black text-rose-500 hover:underline cursor-pointer">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <tr x-show="editDoctor === '{{ $d->id_dokter }}'" x-cloak>
                                <td colspan="4" class="p-6 bg-slate-50/60">
                                    <form action="{{ route('admin.doctor.update', $d->id_dokter) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                        @csrf @method('PUT')
                                        <div class="grid md:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-1">Nama & Gelar</label>
                                                <input type="text" name="nama_lengkap" value="{{ $d->nama_lengkap }}" class="w-full px-5 py-3 text-sm border border-slate-100 bg-white rounded-[14px] focus:ring-4 focus:ring-[#21a698]/5 focus:border-[#21a698]/30 outline-none transition-all font-bold" required>
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-1">Spesialisasi</label>
                                                <input type="text" name="spesialisasi" value="{{ $d->spesialisasi }}" class="w-full px-5 py-3 text-sm border border-slate-100 bg-white rounded-[14px] focus:ring-4 focus:ring-[#21a698]/5 focus:border-[#21a698]/30 outline-none transition-all font-bold" required>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-1">Foto Profil (kosongkan jika tidak diganti, maks 2MB)</label>
                                            <div class="flex items-center gap-4">
                                                @if($d->foto_profil)
                                                    <img src="{{ asset('storage/' . $d->foto_profil) }}" alt="{{ $d->nama_lengkap }}" class="w-14 h-14 object-cover rounded-full border border-white shadow-sm">
                                                @endif
                                                <input type="file" name="foto_profil" accept="image/*" class="text-xs font-bold text-slate-600">
                                            </div>
                                        </div>
                                        @php $jadwal = $d->schedules->first(); @endphp
                                        <div class="grid md:grid-cols-3 gap-4">
                                            <div>
                                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-1">Hari</label>
                                                <select name="hari" class="w-full px-4 py-3 text-sm bg-white border border-slate-100 rounded-[14px] font-bold focus:ring-2 focus:ring-[#21a698]/10 outline-none">
                                                    @foreach(['senin','selasa','rabu','kamis','jumat','sabtu','minggu'] as $hari)
                                                        <option value="{{ $hari }}" @selected($jadwal?->hari === $hari)>{{ ucfirst($hari) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-1">Jam Mulai</label>
                                                <input type="time" name="jam_mulai" value="{{ $jadwal?->jam_mulai }}" class="w-full px-4 py-3 text-sm bg-white border border-slate-100 rounded-[14px] font-bold focus:ring-2 focus:ring-[#21a698]/10 outline-none">
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-1">Jam Selesai</label>
                                                <input type="time" name="jam_selesai" value="{{ $jadwal?->jam_selesai }}" class="w-full px-4 py-3 text-sm bg-white border border-slate-100 rounded-[14px] font-bold focus:ring-2 focus:ring-[#21a698]/10 outline-none">
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-4">
                                            <button type="submit" class="px-6 py-3 bg-[#21a698] text-white text-xs font-black rounded-[14px] shadow-lg press-active hover:bg-[#1c8d81] transition cursor-pointer">Simpan Perubahan</button>
                                            <button type="button" @click="editDoctor = null" class="text-xs font-black text-slate-400 hover:underline cursor-pointer">Batal</button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="p-20 text-center text-slate-400 font-bold">Tidak ada Dokter</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Section 3: Data Fasilitas -->
        <div x-show="tab === 'fasilitas'" x-cloak>
            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Form Fasilitas -->
                <div class="bg-white p-8 rounded-[14px] border border-white shadow-neomorph h-fit">
                    <h3 class="text-xl font-black text-slate-900 mb-6">Tambah Fasilitas</h3>
                    <form action="{{ route('admin.facility.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4" x-data="{ facPreview: null }">
                        @csrf
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-1">Nama Fasilitas</label>
                            <input type="text" name="nama_fasilitas" class="w-full px-5 py-3 text-sm border border-slate-100 bg-slate-50 rounded-[14px] focus:bg-white focus:ring-4 focus:ring-[#21a698]/5 focus:border-[#21a698]/30 outline-none transition-all font-bold" required>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-1">Keterangan / Fungsi</label>
                            <textarea name="keterangan" rows="4" class="w-full px-5 py-3 text-sm border border-slate-100 bg-slate-50 rounded-[14px] focus:bg-white focus:ring-4 focus:ring-[#21a698]/5 focus:border-[#21a698]/30 outline-none transition-all font-bold resize-none"></textarea>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-1">Foto Fasilitas (opsional, maks 2MB)</label>
                            <div class="p-4 border-2 border-dashed border-slate-200 rounded-[14px] text-center bg-slate-50">
                                <input type="file" name="media_gambar" accept="image/*" @change="facPreview = URL.createObjectURL($event.target.files[0])" class="hidden" id="file_facility">
                                <label for="file_facility" class="cursor-pointer text-xs font-bold text-[#21a698] hover:underline">Pilih Foto</label>
                                <template x-if="facPreview">
                                    <img :src="facPreview" class="mt-4 h-32 w-full object-cover rounded-[14px] border border-white shadow-sm">
                                </template>
                            </div>
                        </div>
                        <button class="w-full cursor-pointer py-4 bg-teal-primary text-white font-black rounded-[14px] shadow-neomorph-lg press-active transition hover:bg-[#1c8d81]">Simpan Fasilitas</button>
                    </form>
                </div>

                <!-- List Fasilitas -->
                <div class="lg:col-span-2 bg-white rounded-[14px] border border-white shadow-neomorph overflow-hidden" x-data="{ editFacility: null }">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 border-b border-slate-100">
                            <tr>
                                <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Foto</th>
                                <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Fasilitas</th>
                                <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Deskripsi</th>
                                <th class="p-6 text-right text-[10px] font-black text-slate-400 uppercase tracking-widest">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($facilities as $f)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="p-6">
                                    @if($f->media_gambar)
                                        <img src="{{ asset('storage/' . $f->media_gambar) }}" alt="{{ $f->nama_fasilitas }}" class="w-20 h-12 object-cover rounded-[14px] border border-white shadow-sm">
                                    @else
                                        <span class="text-slate-300 text-xs font-bold">Tidak ada foto</span>
                                    @endif
                                </td>
                                <td class="p-6 font-bold text-slate-900">{{ $f->nama_fasilitas }}</td>
                                <td class="p-6 text-slate-500 text-xs leading-relaxed max-w-xs">{{ $f->keterangan }}</td>
                                <td class="p-6 text-right">
                                    <div class="flex items-center justify-end gap-4">
                                        <button type="button" @click="editFacility = editFacility === '{{ $f->id_fasilitas }}' ? null : '{{ $f->id_fasilitas }}'" class="text-xs font-black text-[#21a698] hover:underline cursor-pointer">Edit</button>
                                        <form action="{{ route('admin.facility.destroy', $f->id_fasilitas) }}" method="POST" onsubmit="return confirm('Hapus fasilitas ini?')">
                                            @csrf @method('DELETE')
                                            <button class="text-xs font-black text-rose-500 hover:underline cursor-pointer">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <tr x-show="editFacility === '{{ $f->id_fasilitas }}'" x-cloak>
                                <td colspan="4" class="p-6 bg-slate-50/60">
                                    <form action="{{ route('admin.facility.update', $f->id_fasilitas) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                        @csrf @method('PUT')
                                        <div>
                                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-1">Nama Fasilitas</label>
                                            <input type="text" name="nama_fasilitas" value="{{ $f->nama_fasilitas }}" class="w-full px-5 py-3 text-sm border border-slate-100 bg-white rounded-[14px] focus:ring-4 focus:ring-[#21a698]/5 focus:border-[#21a698]/30 outline-none transition-all font-bold" required>
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-1">Keterangan / Fungsi</label>
                                            <textarea name="keterangan" rows="3" class="w-full px-5 py-3 text-sm border border-slate-100 bg-white rounded-[14px] focus:ring-4 focus:ring-[#21a698]/5 focus:border-[#21a698]/30 outline-none transition-all font-bold resize-none">{{ $f->keterangan }}</textarea>
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 px-1">Foto Fasilitas (kosongkan jika tidak diganti, maks 2MB)</label>
                                            <div class="flex items-center gap-4">
                                                @if($f->media_gambar)
                                                    <img src="{{ asset('storage/' . $f->media_gambar) }}" alt="{{ $f->nama_fasilitas }}" class="w-20 h-12 object-cover rounded-[14px] border border-white shadow-sm">
                                                @endif
                                                <input type="file" name="media_gambar" accept="image/*" class="text-xs font-bold text-slate-600">
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-4">
                                            <button type="submit" class="px-6 py-3 bg-[#21a698] text-white text-xs font-black rounded-[14px] shadow-lg press-active hover:bg-[#1c8d81] transition cursor-pointer">Simpan Perubahan</button>
                                            <button type="button" @click="editFacility = null" class="text-xs font-black text-slate-400 hover:underline cursor-pointer">Batal</button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="p-20 text-center text-slate-400 font-bold">Tidak ada Fasilitas</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Section 4: Ulasan -->
        <div x-show="tab === 'ulasan'" x-cloak>
            <div class="bg-white rounded-[14px] border border-white shadow-neomorph overflow-hidden" x-data="{ openComment: null }">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Pengirim</th>
                            <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Rating</th>
                            <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Komentar</th>
                            <th class="p-6 text-right text-[10px] font-black text-slate-400 uppercase tracking-widest">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($comments as $c)
                        <tr class="hover:bg-slate-50/50 transition cursor-pointer" @click="openComment = openComment === '{{ $c->id_komentar }}' ? null : '{{ $c->id_komentar }}'">
                            <td class="p-6">
                                <div class="font-bold text-slate-900">{{ $c->nama_lengkap }}</div>
                                <div class="text-[10px] text-slate-400 mt-1">{{ substr($c->email, 0, 3) }}***@{{ explode('@', $c->email)[1] ?? 'hidden' }}</div>
                            </td>
                            <td class="p-6"><span class="px-3 py-1 bg-amber-50 text-amber-600 rounded-full text-[10px] font-black">{{ $c->rating }} ★</span></td>
                            <td class="p-6 text-slate-500 text-xs italic">"{{ Str::limit($c->isi_komentar, 80) }}"</td>
                            <td class="p-6 text-right">
                                <div class="flex items-center justify-end gap-4" @click.stop>
                                    <button type="button" @click="openComment = openComment === '{{ $c->id_komentar }}' ? null : '{{ $c->id_komentar }}'" class="text-xs font-black text-[#21a698] hover:underline cursor-pointer">Detail</button>
                                    <form action="{{ route('admin.comment.destroy', $c->id_komentar) }}" method="POST" onsubmit="return confirm('Hapus komentar?')">
                                        @csrf @method('DELETE')
                                        <button class="text-xs font-black text-rose-500 hover:underline cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <tr x-show="openComment === '{{ $c->id_komentar }}'" x-cloak>
                            <td colspan="4" class="p-6 bg-slate-50/60">
                                <div class="grid md:grid-cols-2 gap-6">
                                    <div class="space-y-2 text-sm">
                                        <p><span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Nama Pengirim</span><br><span class="font-bold text-slate-900">{{ $c->nama_lengkap }}</span></p>
                                        <p><span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Email</span><br><span class="font-bold text-slate-900">{{ $c->email }}</span></p>
                                        <p><span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Rating</span><br><span class="px-3 py-1 bg-amber-50 text-amber-600 rounded-full text-[10px] font-black">{{ $c->rating }} ★</span></p>
                                        <p><span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Waktu Kirim</span><br><span class="font-bold text-slate-700">{{ $c->created_at?->format('d M Y H:i') }} ({{ $c->created_at?->diffForHumans() }})</span></p>
                                    </div>
                                    <div>
                                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Komentar Lengkap</p>
                                        <p class="text-slate-700 text-sm leading-relaxed italic whitespace-pre-wrap">"{{ $c->isi_komentar }}"</p>
                                    </div>
                                </div>
                                <div class="flex flex-wrap items-center gap-4 mt-6">
                                    <a href="mailto:{{ $c->email }}?subject={{ urlencode('Re: Ulasan Anda - Klinik Muhammadiyah Ende') }}&body={{ urlencode('Halo '.$c->nama_lengkap.', terima kasih atas ulasan Anda untuk Klinik Muhammadiyah Ende. ') }}" class="px-6 py-3 bg-[#21a698] text-white text-xs font-black rounded-[14px] shadow-lg press-active hover:bg-[#1c8d81] transition cursor-pointer">Balas via Email</a>
                                    <button type="button" @click="openComment = null" class="text-xs font-black text-slate-400 hover:underline cursor-pointer">Tutup</button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="p-20 text-center text-slate-400 font-bold">Belum ada ulasan pengunjung</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section 5: Logs -->
        <div x-show="tab === 'logs'" x-cloak>
            <div class="bg-white rounded-[14px] border border-white shadow-neomorph overflow-hidden">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Waktu</th>
                            <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Admin</th>
                            <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Aksi</th>
                            <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($logs as $l)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="p-6 text-[10px] font-bold text-slate-400">{{ $l->created_at->format('d M Y H:i') }}</td>
                            <td class="p-6 font-bold text-slate-700">{{ $l->user->nama_lengkap ?? 'System' }}</td>
                            <td class="p-6"><span class="px-3 py-1 bg-teal-50 text-[#21a698] rounded-full text-[10px] font-black">{{ $l->aksi }}</span></td>
                            <td class="p-6 text-slate-500 text-xs">{{ $l->deskripsi }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="p-20 text-center text-slate-400 font-bold">Belum ada aktivitas tercatat</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
