<?php

namespace App\Livewire\Profile;

use App\Enums\ActivityAction;
use App\Services\ActivityLogService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;

class ProfilePage extends Component
{
    public string $name = '';

    public string $email = '';

    public string $current_password = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function mount(): void
    {
        $user = auth()->user();
        $this->name = $user->name;
        $this->email = $user->email;
    }

    public function updateProfile(ActivityLogService $activityLogService): void
    {
        $user = auth()->user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Alamat email sudah digunakan pengguna lain.',
        ]);

        // Role tidak pernah diubah dari profil pengguna.
        $user->update([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
        ]);

        $activityLogService->log(
            action: ActivityAction::ProfileUpdated,
            description: "Pengguna {$user->name} memperbarui informasi profil.",
            user: $user
        );

        $this->dispatch('notify', type: 'success', message: 'Informasi profil berhasil diperbarui.');
    }

    public function updatePassword(ActivityLogService $activityLogService): void
    {
        $user = auth()->user();

        $validated = $this->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        $this->reset(['current_password', 'password', 'password_confirmation']);

        $activityLogService->log(
            action: ActivityAction::ProfileUpdated,
            description: "Pengguna {$user->name} mengganti kata sandi akun.",
            user: $user
        );

        $this->dispatch('notify', type: 'success', message: 'Kata sandi berhasil diperbarui.');
    }

    public function render()
    {
        return view('livewire.profile.profile-page', [
            'user' => auth()->user(),
        ])->layout('layouts.app', [
            'title' => 'Profil Pengguna',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => auth()->user()->isAdmin() ? route('admin.dashboard') : route('staff.dashboard')],
                ['label' => 'Profil Pengguna'],
            ],
        ]);
    }
}
