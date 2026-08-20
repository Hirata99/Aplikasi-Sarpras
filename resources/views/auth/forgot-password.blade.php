<x-guest-layout>
    <!-- Container Card Putih -->
    <div class="max-w-md mx-auto my-8 p-8 bg-white rounded-3xl shadow-lg border border-slate-100">
        
        <!-- Header Text -->
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-slate-900 mb-2">
                Selamat Datang Kembali
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 max-w-xs mx-auto leading-relaxed">
                Masukkan alamat email Anda untuk menerima tautan pemulihan kata sandi.
            </p>
        </div>

        <!-- Session Status Alert -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <!-- Email Address Field -->
            <div>
                <label for="email" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-2">
                    ALAMAT EMAIL
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                        </svg>
                    </span>
                    <input id="email" 
                           type="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required 
                           autofocus 
                           placeholder="admin@gmail.com"
                           class="w-full pl-10 pr-4 py-3 text-sm bg-[#edf2f7] border-0 rounded-xl text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-rose-600" />
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit" 
                        class="w-full flex items-center justify-center gap-2 py-3 px-4 bg-[#4f46e5] hover:bg-[#4338ca] text-white text-sm font-semibold rounded-xl shadow-md transition-all">
                    <span>Kirim Tautan Reset</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </button>
            </div>
        </form>

        <!-- Card Footer -->
        <div class="mt-8 text-center border-t border-slate-100 pt-5">
            <p class="text-xs text-slate-500">
                Sudah ingat kata sandi? 
                <a href="{{ route('login') }}" class="font-bold text-[#4f46e5] hover:underline">
                    Masuk sekarang
                </a>
            </p>
        </div>

    </div>
</x-guest-layout>