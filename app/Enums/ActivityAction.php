<?php

namespace App\Enums;

enum ActivityAction: string
{
    case Login = 'login';
    case Logout = 'logout';
    case DocumentCreated = 'document_created';
    case DocumentUpdated = 'document_updated';
    case FileUploaded = 'file_uploaded';
    case VersionUploaded = 'version_uploaded';
    case StatusChanged = 'status_changed';
    case DocumentArchived = 'document_archived';
    case DocumentRestored = 'document_restored';
    case DocumentDeleted = 'document_deleted';
    case CategoryCreated = 'category_created';
    case CategoryUpdated = 'category_updated';
    case CategoryToggled = 'category_toggled';
    case UserCreated = 'user_created';
    case UserUpdated = 'user_updated';
    case UserToggled = 'user_toggled';
    case ProfileUpdated = 'profile_updated';

    public function label(): string
    {
        return match ($this) {
            self::Login => 'Login',
            self::Logout => 'Logout',
            self::DocumentCreated => 'Buat Dokumen',
            self::DocumentUpdated => 'Edit Metadata',
            self::FileUploaded => 'Unggah File',
            self::VersionUploaded => 'Unggah Versi Baru',
            self::StatusChanged => 'Ubah Status',
            self::DocumentArchived => 'Arsipkan Dokumen',
            self::DocumentRestored => 'Pulihkan Dokumen',
            self::DocumentDeleted => 'Hapus Dokumen',
            self::CategoryCreated => 'Tambah Kategori',
            self::CategoryUpdated => 'Edit Kategori',
            self::CategoryToggled => 'Ubah Status Kategori',
            self::UserCreated => 'Tambah Pengguna',
            self::UserUpdated => 'Edit Pengguna',
            self::UserToggled => 'Ubah Status Pengguna',
            self::ProfileUpdated => 'Perbarui Profil',
        };
    }
}
