<?php

namespace App\Enums;

enum DocumentStatus: string
{
    case Draft = 'draft';
    case Review = 'review';
    case Approved = 'approved';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Review => 'Review',
            self::Approved => 'Approved',
            self::Archived => 'Archived',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Draft => 'Dokumen masih disiapkan oleh pembuat.',
            self::Review => 'Dokumen sedang diperiksa secara administratif.',
            self::Approved => 'Dokumen tercatat telah disetujui secara administratif.',
            self::Archived => 'Dokumen dipindahkan ke arsip dan bersifat nonaktif.',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Draft => 'bg-slate-100 text-slate-700 border-slate-200',
            self::Review => 'bg-sky-50 text-sky-700 border-sky-200',
            self::Approved => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            self::Archived => 'bg-slate-800/10 text-slate-800 border-slate-300',
        };
    }

    /**
     * Daftar status tujuan yang diizinkan sesuai TRD 8.1 dan role pengguna.
     *
     * @return list<self>
     */
    public function allowedTransitions(UserRole $role, bool $isOwner = false): array
    {
        return match ($this) {
            self::Draft => ($role === UserRole::Admin || $isOwner)
                ? [self::Review]
                : [],
            self::Review => $role === UserRole::Admin
                ? [self::Approved, self::Draft]
                : [],
            self::Approved => $role === UserRole::Admin
                ? [self::Archived]
                : [],
            self::Archived => $role === UserRole::Admin
                ? [self::Approved]
                : [],
        };
    }

    public function canTransitionTo(self $target, UserRole $role, bool $isOwner = false): bool
    {
        return in_array($target, $this->allowedTransitions($role, $isOwner), true);
    }

    public function transitionActionLabel(self $target): string
    {
        return match ([$this, $target]) {
            [self::Draft, self::Review] => 'Kirim untuk Review',
            [self::Review, self::Approved] => 'Tandai Disetujui',
            [self::Review, self::Draft] => 'Kembalikan untuk Perbaikan',
            [self::Approved, self::Archived] => 'Arsipkan Dokumen',
            [self::Archived, self::Approved] => 'Pulihkan Dokumen',
            default => 'Ubah Status',
        };
    }
}
