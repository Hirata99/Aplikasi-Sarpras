<x-guest-layout>
    <div class="max-w-md mx-auto">
        
        <!-- Header Brand / Logo Utama -->
        <div class="flex flex-col items-center justify-center text-center mb-8 space-y-3">
            <a href="{{ route('home') }}" class="group flex flex-col items-center gap-3">
                <!-- Icon Badge Besar -->
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-indigo-600 to-violet-600 flex items-center justify-center text-white shadow-lg shadow-indigo-500/30 group-hover:scale-105 transition-transform duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                    </svg>
                </div>
                
                <!-- Teks Judul Brand -->
                <div class="flex flex-col items-center">
                    <span class="font-extrabold text-2xl tracking-tight text-slate-900">
                        Pengaduan<span class="text-indigo-600">Sekolah</span>
                    </span>
                    <span class="text-xs font-semibold tracking-widest text-slate-400 uppercase mt-0.5">Lupa Kata Sandi</span>
                </div>
            </a>
            <p class="text-xs sm:text-sm text-slate-500 max-w-xs pt-1">
                Masukkan alamat email yang terdaftar. Kami akan mengirimkan tautan untuk mengatur ulang kata sandi Anda.
            </p>
        </div>

        <!-- Auth Card Container -->
        <div class="bg-white/80 backdrop-blur-xl border border-slate-200/80 shadow-xl shadow-slate-200/50 rounded-2xl p-6 sm:p-8">

            <!-- Session Status Alert -->
            <x-auth-session-status class="mb-5" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                <!-- Email Address Field -->
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                        Alamat Email
                    </label>
                    <div class="relative rounded-xl shadow-xs">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                            </svg>
                        </div>
                        <input id="email" 
                               type="email" 
                               name="email" 
                               value="{{ old('email') }}" 
                               required 
                               autofocus 
                               autocomplete="username" 
                               placeholder="nama@sekolah.sch.id"
                               class="block w-full pl-10 pr-4 py-2.5 text-sm bg-slate-50/50 border border-slate-200 rounded-xl text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition-all">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-rose-600" />
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button type="submit" 
                            class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 active:scale-[0.99] rounded-xl shadow-md shadow-indigo-200 transition-all">
                        <span>Kirim Tautan Reset Password</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </button>
                </div>
            </form>

            <!-- Card Footer / Link Kembali ke Login -->
            <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                <p class="text-xs text-slate-500">
                    Kunci kata sandi sudah ingat? 
                    <a href="{{ route('login') }}" class="font-bold text-indigo-600 hover:text-indigo-700 transition">Kembali ke halaman Masuk</a>
                </p>
            </div>
        </div>

    </div>
</x-guest-layout>