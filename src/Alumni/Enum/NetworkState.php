<?php

namespace App\Alumni\Enum;

enum NetworkState: string
{

    case STATE_PUBLIC = "state_public";
    case STATE_CLOSED = "state_closed";
    case STATE_PRIVATE = "state_private";

    public static function getAvailableTypes(): array
    {
        return [
            self::STATE_PUBLIC->value => 'öffentlich',
            self::STATE_CLOSED->value => 'Nur für verifizierte Alumni',
            self::STATE_PRIVATE->value => 'Nur eigene Schule',
        ];
    }

    public function label(): string
    {
        return match ($this) {
            self::STATE_PUBLIC => 'öffentlich',
            self::STATE_CLOSED => 'Nur für verifizierte Alumni',
            self::STATE_PRIVATE => 'Nur eigene Schule',
        };
    }

}