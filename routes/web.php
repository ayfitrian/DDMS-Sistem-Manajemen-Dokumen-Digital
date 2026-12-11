<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DocumentExportController;
use App\Http\Controllers\DocumentFileController;
use App\Livewire\Admin\ActivityLogIndex;
use App\Livewire\Admin\Categories\CategoryForm;
use App\Livewire\Admin\Categories\CategoryIndex;
use App\Livewire\Admin\Users\UserForm;
use App\Livewire\Admin\Users\UserIndex;
use App\Livewire\Dashboard\AdminDashboard;
use App\Livewire\Dashboard\StaffDashboard;
use App\Livewire\Documents\DocumentForm;
use App\Livewire\Documents\DocumentIndex;
use App\Livewire\Documents\DocumentShow;
use App\Livewire\Documents\DocumentVersions;
use App\Livewire\Profile\ProfilePage;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('staff.dashboard');
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', function () {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('staff.dashboard');
    })->name('dashboard');

    Route::get('/staff/dashboard', StaffDashboard::class)->name('staff.dashboard');

    // Documents (Admin & Staff with Policy enforcement)
    Route::get('/documents', DocumentIndex::class)->name('documents.index');
    Route::get('/documents/mine', DocumentIndex::class)->name('documents.mine');
    Route::get('/documents/export', DocumentExportController::class)->name('documents.export');
    Route::get('/documents/create', DocumentForm::class)->name('documents.create');
    Route::get('/documents/{document}', DocumentShow::class)->name('documents.show');
    Route::get('/documents/{document}/edit', DocumentForm::class)->name('documents.edit');
    Route::get('/documents/{document}/versions', DocumentVersions::class)->name('documents.versions');
    Route::get('/documents/{document}/download/{version?}', [DocumentFileController::class, 'download'])->name('documents.download');
    Route::get('/documents/{document}/preview/{version?}', [DocumentFileController::class, 'preview'])->name('documents.preview');

    // Profile
    Route::get('/profile', ProfilePage::class)->name('profile.edit');

    // Admin Routes
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/dashboard', AdminDashboard::class)->name('dashboard');

        Route::get('/categories', CategoryIndex::class)->name('categories.index');
        Route::get('/categories/create', CategoryForm::class)->name('categories.create');
        Route::get('/categories/{category}/edit', CategoryForm::class)->name('categories.edit');

        Route::get('/users', UserIndex::class)->name('users.index');
        Route::get('/users/create', UserForm::class)->name('users.create');
        Route::get('/users/{user}/edit', UserForm::class)->name('users.edit');

        Route::get('/activity-logs', ActivityLogIndex::class)->name('activity-logs');
    });
});
