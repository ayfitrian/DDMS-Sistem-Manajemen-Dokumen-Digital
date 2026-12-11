<?php

namespace App\Livewire\Admin\Users;

use App\Enums\ActivityAction;
use App\Enums\UserRole;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;

class UserForm extends Component
{
    public ?User $userModel = null;

    public bool $isEdit = false;

    public string $name = '';

    public string $email = '';

    public string $role = 'staff';

    public bool $is_active = true;

    public string $password = '';

    public string $password_confirmation = '';

    public function mount(?User $user = null): void
    {
        if ($user && $user->exists) {
            Gate::authorize('update', $user);
            $this->userModel = $user;
            $this->isEdit = true;
            $this->name = $user->name;
            $this->email = $user->email;
            $this->role = $user->role->value;
            $this->is_active = (bool) $user->is_active;
        } else {
            Gate::authorize('create', User::class);
        }
    }

    public function save(ActivityLogService $activityLogService): mixed
    {
        $rules = [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150', Rule::unique('users', 'email')->ignore($this->userModel?->id)],
            'role' => ['required', new Enum(UserRole::class)],
            'is_active' => ['boolean'],
        ];

        if ($this->isEdit) {
            $rules['password'] = ['nullable', 'confirmed', Password::min(8)];
        } else {
            $rules['password'] = ['required', 'confirmed', Password::min(8)];
        }

        $validated = $this->validate($rules, [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Alamat email sudah terdaftar.',
            'role.required' => 'Role pengguna wajib dipilih.',
            'password.required' => 'Kata sandi wajib diisi untuk akun baru.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        if ($this->isEdit) {
            Gate::authorize('update', $this->userModel);

            // Cegah Admin menonaktifkan atau menurunkan role dirinya sendiri
            if ($this->userModel->id === auth()->id()) {
                $validated['role'] = UserRole::Admin->value;
                $validated['is_active'] = true;
            }

            $payload = [
                'name' => trim($validated['name']),
                'email' => strtolower(trim($validated['email'])),
                'role' => UserRole::from($validated['role']),
                'is_active' => (bool) $validated['is_active'],
            ];

            if (! empty($validated['password'])) {
                $payload['password'] = Hash::make($validated['password']);
            }

            $this->userModel->update($payload);

            $activityLogService->log(
                action: ActivityAction::UserUpdated,
                description: "Memperbarui akun pengguna {$this->userModel->name} ({$this->userModel->email}, role: {$this->userModel->role->label()}).",
                user: auth()->user()
            );

            session()->flash('status', 'Data pengguna berhasil diperbarui.');
        } else {
            Gate::authorize('create', User::class);

            $created = User::create([
                'name' => trim($validated['name']),
                'email' => strtolower(trim($validated['email'])),
                'role' => UserRole::from($validated['role']),
                'is_active' => (bool) $validated['is_active'],
                'password' => Hash::make($validated['password']),
                'email_verified_at' => now(),
            ]);

            $activityLogService->log(
                action: ActivityAction::UserCreated,
                description: "Membuat akun pengguna baru {$created->name} ({$created->email}, role: {$created->role->label()}).",
                user: auth()->user()
            );

            session()->flash('status', 'Pengguna baru berhasil ditambahkan.');
        }

        return $this->redirectRoute('admin.users.index');
    }

    public function render()
    {
        $pageTitle = $this->isEdit ? 'Edit Pengguna' : 'Tambah Pengguna';

        return view('livewire.admin.users.user-form', [
            'roles' => UserRole::cases(),
            'isSelf' => $this->isEdit && $this->userModel?->id === auth()->id(),
        ])->layout('layouts.app', [
            'title' => $pageTitle,
            'breadcrumbs' => [
                ['label' => 'Dashboard Admin', 'url' => route('admin.dashboard')],
                ['label' => 'Manajemen Pengguna', 'url' => route('admin.users.index')],
                ['label' => $pageTitle],
            ],
        ]);
    }
}
