<div class="max-w-2xl space-y-6">
    <div>
        <h2 class="text-xl font-bold text-[#7F1D1D]">{{ $isEdit ? 'Edit Akun Pengguna' : 'Tambah Pengguna Baru' }}</h2>
        <p class="text-sm text-slate-500 mt-0.5">Tetapkan peran (Admin/Staff) dan status aktif akun.</p>
    </div>

    <form wire:submit="save" class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="user_name" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                <input id="user_name" type="text" wire:model="name" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#B91C1C] focus:outline-none focus:ring-2 focus:ring-[#B91C1C]/20">
                @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="user_email" class="block text-sm font-medium text-slate-700 mb-1.5">Alamat Email <span class="text-rose-500">*</span></label>
                <input id="user_email" type="email" wire:model="email" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#B91C1C] focus:outline-none focus:ring-2 focus:ring-[#B91C1C]/20">
                @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="user_role" class="block text-sm font-medium text-slate-700 mb-1.5">Role <span class="text-rose-500">*</span></label>
                <select id="user_role" wire:model="role" @disabled($isSelf) class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#B91C1C] focus:outline-none disabled:bg-slate-100">
                    @foreach($roles as $r)
                        <option value="{{ $r->value }}">{{ $r->label() }}</option>
                    @endforeach
                </select>
                @if($isSelf)
                    <p class="mt-1 text-xs text-slate-400">Role akun sendiri tidak dapat diturunkan.</p>
                @endif
                @error('role') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-end pb-2">
                <label class="inline-flex items-center gap-2.5 cursor-pointer">
                    <input type="checkbox" wire:model="is_active" @disabled($isSelf) class="rounded border-slate-300 text-[#B91C1C] focus:ring-[#B91C1C] disabled:opacity-60">
                    <span class="text-sm font-medium text-slate-800">Akun Aktif (dapat login)</span>
                </label>
            </div>
        </div>

        <div class="pt-3 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="user_password" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Kata Sandi {{ $isEdit ? '(Opsional)' : '' }} @if(!$isEdit) <span class="text-rose-500">*</span> @endif
                </label>
                <input id="user_password" type="password" wire:model="password" placeholder="{{ $isEdit ? 'Kosongkan jika tidak diubah' : 'Minimal 8 karakter' }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#B91C1C] focus:outline-none">
                @error('password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="user_password_confirmation" class="block text-sm font-medium text-slate-700 mb-1.5">Konfirmasi Kata Sandi</label>
                <input id="user_password_confirmation" type="password" wire:model="password_confirmation" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#B91C1C] focus:outline-none">
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-2 border-t border-slate-100">
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-sm font-medium text-slate-700">Batal</a>
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#B91C1C] hover:bg-[#991B1B] text-white text-sm font-semibold cursor-pointer">
                {{ $isEdit ? 'Simpan Perubahan' : 'Buat Pengguna' }}
            </button>
        </div>
    </form>
</div>
