<?php

namespace App\Livewire\Admin\Categories;

use App\Enums\ActivityAction;
use App\Models\DocumentCategory;
use App\Services\ActivityLogService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Component;

class CategoryForm extends Component
{
    public ?DocumentCategory $category = null;

    public bool $isEdit = false;

    public string $name = '';

    public string $description = '';

    public bool $is_active = true;

    public function mount(?DocumentCategory $category = null): void
    {
        if ($category && $category->exists) {
            Gate::authorize('update', $category);
            $this->category = $category;
            $this->isEdit = true;
            $this->name = $category->name;
            $this->description = (string) ($category->description ?? '');
            $this->is_active = (bool) $category->is_active;
        } else {
            Gate::authorize('create', DocumentCategory::class);
        }
    }

    public function save(ActivityLogService $activityLogService): mixed
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'min:2', 'max:100', Rule::unique('document_categories', 'name')->ignore($this->category?->id)],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['boolean'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori sudah terdaftar.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
        ]);

        if ($this->isEdit) {
            Gate::authorize('update', $this->category);
            $this->category->update([
                'name' => trim($validated['name']),
                'description' => $validated['description'] ?? null,
                'is_active' => (bool) $validated['is_active'],
            ]);

            $activityLogService->log(
                action: ActivityAction::CategoryUpdated,
                description: "Memperbarui kategori '{$this->category->name}'.",
                user: auth()->user()
            );

            session()->flash('status', 'Kategori berhasil diperbarui.');
        } else {
            Gate::authorize('create', DocumentCategory::class);
            $created = DocumentCategory::create([
                'name' => trim($validated['name']),
                'description' => $validated['description'] ?? null,
                'is_active' => (bool) $validated['is_active'],
            ]);

            $activityLogService->log(
                action: ActivityAction::CategoryCreated,
                description: "Menambahkan kategori baru '{$created->name}'.",
                user: auth()->user()
            );

            session()->flash('status', 'Kategori baru berhasil ditambahkan.');
        }

        return $this->redirectRoute('admin.categories.index');
    }

    public function render()
    {
        $pageTitle = $this->isEdit ? 'Edit Kategori' : 'Tambah Kategori';

        return view('livewire.admin.categories.category-form')->layout('layouts.app', [
            'title' => $pageTitle,
            'breadcrumbs' => [
                ['label' => 'Dashboard Admin', 'url' => route('admin.dashboard')],
                ['label' => 'Manajemen Kategori', 'url' => route('admin.categories.index')],
                ['label' => $pageTitle],
            ],
        ]);
    }
}
