@props(['title' => null, 'breadcrumbs' => []])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title . ' — DDMS' : 'DDMS — Digital Document Management System' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-[#FAFAFA] font-sans antialiased text-slate-900" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">
        {{-- Mobile Sidebar Backdrop --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden"
        ></div>

        {{-- Sidebar --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-[#7F1D1D] text-white flex flex-col transition-transform duration-200 ease-out lg:static lg:shrink-0 shadow-lg lg:shadow-none"
        >
            {{-- Brand --}}
            <div class="h-16 px-5 flex items-center justify-between border-b border-white/15">
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('staff.dashboard') }}" class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-white text-[#B91C1C] flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div>
                        <span class="block text-base font-bold tracking-tight text-white leading-none">DDMS</span>
                        <span class="block text-[11px] text-red-100/80 mt-0.5">Arsip &amp; Dokumen Digital</span>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-md text-red-100 hover:text-white hover:bg-white/10" aria-label="Tutup menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 px-3 py-5 space-y-6 overflow-y-auto">
                <div>
                    <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-red-200/75">Menu Utama</p>
                    <div class="space-y-1">
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-white text-[#7F1D1D] font-semibold shadow-xs' : 'font-medium text-red-50 hover:bg-white/10 hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                <span>Dashboard Admin</span>
                            </a>
                        @else
                            <a href="{{ route('staff.dashboard') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors {{ request()->routeIs('staff.dashboard') ? 'bg-white text-[#7F1D1D] font-semibold shadow-xs' : 'font-medium text-red-50 hover:bg-white/10 hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                <span>Dashboard</span>
                            </a>
                        @endif

                        <a href="{{ route('documents.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors {{ request()->routeIs('documents.index') || request()->routeIs('documents.show') || request()->routeIs('documents.edit') || request()->routeIs('documents.versions') ? 'bg-white text-[#7F1D1D] font-semibold shadow-xs' : 'font-medium text-red-50 hover:bg-white/10 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            <span>{{ auth()->user()->isAdmin() ? 'Semua Dokumen' : 'Dokumen Diizinkan' }}</span>
                        </a>

                        <a href="{{ route('documents.mine') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors {{ request()->routeIs('documents.mine') ? 'bg-white text-[#7F1D1D] font-semibold shadow-xs' : 'font-medium text-red-50 hover:bg-white/10 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                            </svg>
                            <span>Dokumen Saya</span>
                        </a>

                        <a href="{{ route('documents.create') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors {{ request()->routeIs('documents.create') ? 'bg-white text-[#7F1D1D] font-semibold shadow-xs' : 'font-medium text-red-50 hover:bg-white/10 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                            <span>Tambah Dokumen</span>
                        </a>
                    </div>
                </div>

                @if(auth()->user()->isAdmin())
                    <div>
                        <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-red-200/75">Administrasi</p>
                        <div class="space-y-1">
                            <a href="{{ route('admin.categories.index') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors {{ request()->routeIs('admin.categories.*') ? 'bg-white text-[#7F1D1D] font-semibold shadow-xs' : 'font-medium text-red-50 hover:bg-white/10 hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                                <span>Manajemen Kategori</span>
                            </a>

                            <a href="{{ route('admin.users.index') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-white text-[#7F1D1D] font-semibold shadow-xs' : 'font-medium text-red-50 hover:bg-white/10 hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                <span>Manajemen Pengguna</span>
                            </a>

                            <a href="{{ route('admin.activity-logs') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors {{ request()->routeIs('admin.activity-logs') ? 'bg-white text-[#7F1D1D] font-semibold shadow-xs' : 'font-medium text-red-50 hover:bg-white/10 hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                </svg>
                                <span>Activity Log</span>
                            </a>
                        </div>
                    </div>
                @endif

                <div>
                    <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-red-200/75">Akun</p>
                    <div class="space-y-1">
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors {{ request()->routeIs('profile.*') ? 'bg-white text-[#7F1D1D] font-semibold shadow-xs' : 'font-medium text-red-50 hover:bg-white/10 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span>Profil Pengguna</span>
                        </a>
                    </div>
                </div>
            </nav>

            {{-- Footer User Card --}}
            <div class="p-3 border-t border-white/15">
                <div class="px-3 py-2.5 rounded-lg bg-black/15 flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-red-100/80 truncate">{{ auth()->user()->role->label() }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Keluar" class="p-1.5 rounded-md text-red-100 hover:text-white hover:bg-white/15 transition-colors cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Main Content Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Topbar --}}
            <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between sticky top-0 z-30">
                <div class="flex items-center gap-3 min-w-0">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-red-50 hover:text-[#B91C1C]" aria-label="Buka navigasi">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    {{-- Breadcrumb / Page Title --}}
                    <div class="min-w-0">
                        @if(!empty($breadcrumbs))
                            <nav class="flex items-center gap-1.5 text-xs text-slate-500 mb-0.5" aria-label="Breadcrumb">
                                @foreach($breadcrumbs as $crumb)
                                    @if(!$loop->first)
                                        <span class="text-slate-300">/</span>
                                    @endif
                                    @if(!empty($crumb['url']) && !$loop->last)
                                        <a href="{{ $crumb['url'] }}" class="hover:text-[#B91C1C] transition-colors truncate">{{ $crumb['label'] }}</a>
                                    @else
                                        <span class="text-slate-700 font-medium truncate">{{ $crumb['label'] }}</span>
                                    @endif
                                @endforeach
                            </nav>
                        @endif
                        @if($title)
                            <h1 class="text-base sm:text-lg font-semibold text-[#7F1D1D] truncate">{{ $title }}</h1>
                        @endif
                    </div>
                </div>

                {{-- Topbar Account Dropdown --}}
                <div class="flex items-center gap-3" x-data="{ open: false }">
                    <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ auth()->user()->role->badgeClasses() }}">
                        {{ auth()->user()->role->label() }}
                    </span>
                    <div class="relative">
                        <button @click="open = !open" @click.outside="open = false" class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg hover:bg-red-50/70 transition-colors cursor-pointer">
                            <div class="w-8 h-8 rounded-full bg-[#FEF2F2] text-[#B91C1C] font-semibold text-xs flex items-center justify-center border border-red-200">
                                {{ strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}
                            </div>
                            <span class="hidden md:block text-sm font-medium text-slate-700 max-w-[140px] truncate">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div
                            x-show="open"
                            x-cloak
                            x-transition
                            class="absolute right-0 mt-2 w-52 bg-white rounded-xl shadow-lg border border-slate-200 py-1.5 z-50"
                        >
                            <div class="px-4 py-2 border-b border-slate-100">
                                <p class="text-xs font-semibold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-[11px] text-slate-500 truncate">{{ auth()->user()->email }}</p>
                            </div>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-red-50/60 hover:text-[#7F1D1D]">Profil Pengguna</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-[#B91C1C] font-medium hover:bg-red-50 cursor-pointer">Keluar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                {{ $slot }}
            </main>

            <footer class="px-4 sm:px-6 lg:px-8 py-4 border-t border-slate-200 bg-white text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2">
                <span>DDMS — Digital Document Management System (Proyek Portofolio Independen)</span>
                <span>Penyimpanan privat &amp; audit trail aktif</span>
            </footer>
        </div>
    </div>

    <x-toast />
    @livewireScripts
</body>
</html>
