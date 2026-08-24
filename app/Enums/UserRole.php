<?php

namespace App\Enums;

enum UserRole: string
{
    case OPERATOR = 'operator';
    case MAHASISWA = 'mahasiswa';

    public function label(): string
    {
        return match ($this) {
            self::OPERATOR => 'Operator',
            self::MAHASISWA => 'Mahasiswa',
        };
    }

    public function dashboardRoute(): string
    {
        return match ($this) {
            self::OPERATOR => 'admin.dashboard',
            self::MAHASISWA => 'operator.dashboard',
        };
    }
}