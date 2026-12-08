<x-guest-layout>
    <div class="max-w-md w-full">
        <!-- Header -->
        <div class="text-center mb-10">
            <div class="inline-flex w-16 h-16 items-center justify-center bg-[#ff7512] rounded-[14px] shadow-neomorph mb-6">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
            </div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Lupa Password?</h2>
            <p class="text-slate-500 font-bold text-xs uppercase tracking-widest mt-2">Klinik Muhammadiyah Ende</p>
        </div>

        <div class="bg-white p-8 rounded-[14px] shadow-neomorph border border-white">
            <p class="text-xs font-bold text-slate-500 leading-relaxed mb-8">
                {{ __('Masukkan alamat email Anda untuk menerima link reset password.') }}
            </p>

            <!-- Session Status -->
            <x-auth-session-status class="mb-6" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                @csrf

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 px-1">Email Anda</label>
                    <input id="email" class="w-full px-5 py-4 text-sm font-bold bg-slate-50 border-none rounded-[14px] focus:bg-white focus:ring-4 focus:ring-[#21a698]/5 focus:border-[#21a698]/30 outline-none transition-all" type="email" name="email" :value="old('email')" placeholder="admin@klinik.com" required autofocus />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <button type="submit" class="w-full py-5 bg-[#21a698] text-white font-black rounded-[14px] shadow-lg press-active hover:bg-[#1c8d81] transition-all flex items-center justify-center gap-2">
                    <span>Kirim Link Reset</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </button>

                <div class="text-center">
                    <a href="{{ route('login') }}" class="text-xs font-bold text-slate-400 hover:text-slate-900 transition underline">
                        Kembali ke Login
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
