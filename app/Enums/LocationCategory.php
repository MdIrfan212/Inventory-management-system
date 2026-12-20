<?php

namespace App\Enums;

enum LocationCategory: string
{
    case ADMINISTRATION = 'ADMINISTRATION';
    case STORE = 'STORE';
    case LAB = 'LAB';
    case WARD = 'WARD';
    case PHARMACY = 'PHARMACY';

    public function label(): string
    {
        return ucfirst(strtolower($this->value));
    }

    /** Categories that hold and move stock (everything except Administration). */
    public static function operational(): array
    {
        return array_values(array_filter(self::cases(), fn ($c) => $c !== self::ADMINISTRATION));
    }
}
