<div class="max-w-3xl space-y-6">
    {{-- Account Role Summary --}}
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-[#FEF2F2] text-[#B91C1C] font-bold text-base flex items-center justify-center border border-[#B91C1C]/20">
                {{ strtoupper(mb_substr($user->name, 0, 2)) }}
            </div>
            <div>
                <h2 class="text-base font-bold text-[#7F1D1D]">{{ $user->name }}</h2>
                <p class="text-sm text-slate-500">{{ $user->email }}</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $user->role->badgeClasses() }}">
                {{ $user->role->label() }}
            </span>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                Akun Aktif
            </span>
        </div>
    </div>

    {{-- Profile Info Form --}}
    <form wire:submit="updateProfile" class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-5">
        <div>
            <h3 class="text-sm font-semibold text-[#7F1D1D]">Informasi Profil</h3>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui nama tampilan dan alamat email akun Anda.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="profile_name" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lengkap</label>
                <input id="profile_name" type="text" wire:model="name" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#B91C1C] focus:outline-none focus:ring-2 focus:ring-[#B91C1C]/20">
                @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="profile_email" class="block text-sm font-medium text-slate-700 mb-1.5">Alamat Email</label>
                <input id="profile_email" type="email" wire:model="email" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#B91C1C] focus:outline-none focus:ring-2 focus:ring-[#B91C1C]/20">
                @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit" wire:loading.attr="disabled" class="px-4 py-2 rounded-lg bg-[#B91C1C] hover:bg-[#991B1B] text-white text-sm font-semibold transition-colors cursor-pointer">
                <span wire:loading.remove wire:target="updateProfile">Simpan Profil</span>
                <span wire:loading wire:target="updateProfile">Menyimpan...</span>
            </button>
        </div>
    </form>

    {{-- Password Form --}}
    <form wire:submit="updatePassword" class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-5">
        <div>
            <h3 class="text-sm font-semibold text-[#7F1D1D]">Ubah Kata Sandi</h3>
            <p class="text-xs text-slate-500 mt-0.5">Gunakan minimal 8 karakter untuk menjaga keamanan akun.</p>
        </div>

        <div class="space-y-4">
            <div>
                <label for="current_password" class="block text-sm font-medium text-slate-700 mb-1.5">Kata Sandi Saat Ini</label>
                <input id="current_password" type="password" wire:model="current_password" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#B91C1C] focus:outline-none focus:ring-2 focus:ring-[#B91C1C]/20">
                @error('current_password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="new_password" class="block text-sm font-medium text-slate-700 mb-1.5">Kata Sandi Baru</label>
                    <input id="new_password" type="password" wire:model="password" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#B91C1C] focus:outline-none focus:ring-2 focus:ring-[#B91C1C]/20">
                    @error('password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1.5">Konfirmasi Kata Sandi Baru</label>
                    <input id="password_confirmation" type="password" wire:model="password_confirmation" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#B91C1C] focus:outline-none focus:ring-2 focus:ring-[#B91C1C]/20">
                </div>
            </div>
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit" wire:loading.attr="disabled" class="px-4 py-2 rounded-lg bg-[#7F1D1D] hover:bg-[#651414] text-white text-sm font-semibold transition-colors cursor-pointer">
                <span wire:loading.remove wire:target="updatePassword">Perbarui Kata Sandi</span>
                <span wire:loading wire:target="updatePassword">Memperbarui...</span>
            </button>
        </div>
    </form>
</div>
