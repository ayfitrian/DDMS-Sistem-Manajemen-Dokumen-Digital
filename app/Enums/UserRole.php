<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Staff = 'staff';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Staff => 'Staff',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Admin => 'bg-[#7F1D1D] text-white border-[#7F1D1D]',
            self::Staff => 'bg-red-50 text-[#991B1B] border-red-200',
        };
    }
}
