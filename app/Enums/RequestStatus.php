<?php

namespace App\Enums;

enum RequestStatus: string
{
    case New = 'new';
    case Pending = 'pending';
    case Contacted = 'contacted';
    case Scheduled = 'scheduled';
    case Done = 'done';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Nueva',
            self::Pending => 'Pendiente',
            self::Contacted => 'Contactada',
            self::Scheduled => 'Programada',
            self::Done => 'Realizada',
            self::Cancelled => 'Cancelada',
        };
    }
}
