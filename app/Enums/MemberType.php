<?php

namespace App\Enums;

enum MemberType: string
{
    case CLIENT = 'Client';
    case FREELANCER = 'Freelancer';

    public function label(): string
    {
        return match ($this) {
            self::CLIENT => 'عميل',
            self::FREELANCER => 'فرى لانسر',
        };
    }

    public function commissionRate(): float
    {
        return match ($this) {
            self::CLIENT => 0.08,
            self::FREELANCER => 0.15,
        };
    }
}
