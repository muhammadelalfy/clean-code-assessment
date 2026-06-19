<?php

namespace App\Enums;

enum OperationStatus: string
{
    case COMPLETED = 'completed';
    case PENDING = 'pending';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match($this) {
            self::COMPLETED => 'مكتملة',
            self::PENDING => 'معلقة',
            self::CANCELLED => 'ملغاة',
        };
    }
}
