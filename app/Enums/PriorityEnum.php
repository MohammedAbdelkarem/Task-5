<?php

namespace App\Enums;

enum PriorityEnum: string
{
    case URGENT = 'urgent';
    case MEDIUM = 'medium';
    case LOW = 'low';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return match ($this) {
            self::URGENT => 'Urgent',
            self::MEDIUM => 'Medium',
            self::LOW => 'Low',
        };
    }
}

