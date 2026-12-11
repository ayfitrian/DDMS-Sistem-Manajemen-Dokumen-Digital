@component('layouts.guest', ['title' => 'Masuk'])
    <div class="min-h-screen grid lg:grid-cols-12">
        {{-- Left Brand Panel --}}
        <div class="hidden lg:flex lg:col-span-5 relative overflow-hidden bg-[#7F1D1D] text-white p-12 flex-col justify-between">
            {{-- Blurred Red-Tinted Buildings Background --}}
            <img
                src="{{ asset('images/login-buildings.jpg') }}"
                alt=""
                aria-hidden="true"
                class="absolute inset-0 w-full h-full object-cover object-center scale-105 blur-[2px] brightness-90 contrast-110 saturate-0 pointer-events-none select-none"
            >
            <div class="absolute inset-0 bg-[#991B1B]/65 mix-blend-multiply pointer-events-none"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#450A0A]/80 via-[#7F1D1D]/35 to-[#7F1D1D]/55 pointer-events-none"></div>

            <div class="relative z-10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white text-[#B91C1C] flex items-center justify-center shadow-xs">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div>
                        <span class="text-lg font-bold tracking-tight block leading-none">DDMS</span>
                        <span class="text-xs text-red-100/85">Digital Document Management System</span>
                    </div>
                </div>

                <div class="mt-16">
                    <h1 class="text-3xl font-bold leading-snug tracking-tight">
                        Pengelolaan Dokumen Digital yang Terstruktur &amp; Terlacak.
                    </h1>
                    <p class="mt-4 text-sm text-red-100/90 leading-relaxed">
                        Pusatkan penyimpanan berkas administrasi, kendalikan versi dokumen tanpa menimpa arsip lama, dan pantau status serta jejak aktivitas dalam satu platform internal.
                    </p>
                </div>

                <div class="mt-10 space-y-3 text-sm text-red-50">
                    <div class="flex items-center gap-3">
                        <span class="w-2 h-2 rounded-full bg-white"></span>
                        <span>Penyimpanan berkas PDF privat dengan otorisasi per pengguna</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="w-2 h-2 rounded-full bg-white"></span>
                        <span>Riwayat versi dokumen otomatis dan catatan perubahan</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="w-2 h-2 rounded-full bg-white"></span>
                        <span>Pencatatan status operasional &amp; audit trail terpusat</span>
                    </div>
                </div>
            </div>

            <p class="relative z-10 text-xs text-red-200/80">
                Proyek portofolio independen — terinspirasi dari kebutuhan administrasi perkantoran.
            </p>
        </div>

        {{-- Right Login Form --}}
        <div class="lg:col-span-7 flex items-center justify-center p-6 sm:p-12 bg-white lg:bg-[#FAFAFA]">
            <div class="w-full max-w-md">
                <div class="lg:hidden flex items-center gap-3 mb-8">
                    <div class="w-9 h-9 rounded-lg bg-[#7F1D1D] text-white flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div>
                        <span class="text-base font-bold text-[#7F1D1D] block leading-none">DDMS</span>
                        <span class="text-xs text-slate-500">Digital Document Management System</span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-8">
                    <h2 class="text-xl font-bold text-[#7F1D1D]">Masuk ke Sistem</h2>
                    <p class="mt-1 text-sm text-slate-500">Gunakan akun yang telah didaftarkan oleh Administrator.</p>

                    @if (session('status'))
                        <div class="mt-5 p-3.5 rounded-lg bg-[#FEF2F2] border border-red-200 text-sm text-[#7F1D1D]">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Alamat Email</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="email"
                                placeholder="nama@ddms.test"
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#B91C1C] focus:outline-none focus:ring-2 focus:ring-[#B91C1C]/20"
                            >
                            @error('email')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Kata Sandi</label>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="current-password"
                                placeholder="••••••••"
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#B91C1C] focus:outline-none focus:ring-2 focus:ring-[#B91C1C]/20"
                            >
                            @error('password')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between">
                            <label class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                                <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#B91C1C] focus:ring-[#B91C1C]">
                                <span>Ingat sesi saya</span>
                            </label>
                        </div>

                        <button
                            type="submit"
                            class="w-full bg-[#B91C1C] hover:bg-[#991B1B] text-white font-semibold text-sm py-2.5 px-4 rounded-lg transition-colors cursor-pointer"
                        >
                            Masuk
                        </button>
                    </form>

                    @if(app()->isLocal())
                        <div class="mt-6 pt-5 border-t border-slate-100">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Akun Demo (Development)</p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                                <div class="p-2.5 rounded-lg bg-[#FEF2F2]/70 border border-red-100">
                                    <span class="font-semibold text-[#7F1D1D] block">Admin</span>
                                    <span class="text-slate-600 block truncate">admin@ddms.test</span>
                                    <span class="text-slate-500">Pass: password</span>
                                </div>
                                <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200">
                                    <span class="font-semibold text-[#B91C1C] block">Staff</span>
                                    <span class="text-slate-600 block truncate">staff@ddms.test</span>
                                    <span class="text-slate-500">Pass: password</span>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endcomponent
