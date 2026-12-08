<x-guest-layout>
    <div class="max-w-md w-full">
        <!-- Logo Area -->
        <div class="text-center mb-10">
            <div class="inline-flex w-20 h-20 items-center justify-center bg-[#21a698] rounded-[14px] shadow-neomorph-lg mb-6">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Admin Login</h2>
            <p class="text-slate-500 font-bold text-xs uppercase tracking-widest mt-2">Klinik Muhammadiyah Ende</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-6" :status="session('status')" />

        <div class="bg-white p-8 rounded-[14px] shadow-neomorph border border-white">
            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 px-1">Email</label>
                    <input id="email" class="w-full px-5 py-4 text-sm font-bold bg-slate-50 border-none rounded-[14px] focus:bg-white focus:ring-4 focus:ring-[#21a698]/5 focus:border-[#21a698]/30 outline-none transition-all" type="email" name="email" :value="old('email')" placeholder="admin@klinik.com" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 px-1">Password</label>
                    <input id="password" class="w-full px-5 py-4 text-sm font-bold bg-slate-50 border-none rounded-[14px] focus:bg-white focus:ring-4 focus:ring-[#21a698]/5 focus:border-[#21a698]/30 outline-none transition-all"
                                    type="password"
                                    name="password"
                                    placeholder="••••••••"
                                    required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                        <input id="remember_me" type="checkbox" class="w-5 h-5 rounded-lg border-slate-200 text-[#21a698] focus:ring-[#21a698]" name="remember">
                        <span class="ms-3 text-xs font-bold text-slate-600 group-hover:text-[#21a698] transition">Ingat Saya</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-xs font-bold text-[#ff7512] hover:underline" href="{{ route('password.request') }}">
                            Lupa Password?
                        </a>
                    @endif
                </div>

                <button type="submit" class="w-full py-5 bg-slate-900 text-white font-black rounded-[14px] shadow-lg press-active hover:bg-slate-800 transition-all flex items-center justify-center gap-2">
                    <span>Masuk ke Dasbor</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
