<?php

namespace App\User\Enum;

enum DisplayName: string
{

    case FULL = "full";
    case LASTNAME = "initial_lastname";
    case FIRSTNAME = "firstname_initial";

    public static function getAvailableTypes(): array
    {
        return [
            self::FULL->value => 'vollständiger Name',
            self::LASTNAME->value => 'V. Nachname',
            self::FIRSTNAME->value => 'Vorname N.',
        ];
    }

    public function label(): string
    {
        return match ($this) {
            self::FULL => 'vollständiger Name',
            self::LASTNAME => 'V. Nachname',
            self::FIRSTNAME => 'Vorname N.',
        };
    }

}