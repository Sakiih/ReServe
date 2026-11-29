<?php

namespace App\Enums;

enum UserRole: string
{
    case Customer = 'customer';
    case Merchant = 'merchant';
    case Admin = 'admin';
    case SuperAdmin = 'super_admin';

    public function label(): string
    {
        return match ($this) {
            self::Customer => 'Konsumen',
            self::Merchant => 'Mitra',
            self::Admin => 'Admin',
            self::SuperAdmin => 'Super Admin',
        };
    }

    public function dashboardRoute(): string
    {
        return match ($this) {
            self::Customer => 'customer.dashboard',
            self::Merchant => 'merchant.dashboard',
            self::Admin => 'admin.dashboard',
            self::SuperAdmin => 'super-admin.dashboard',
        };
    }
}
