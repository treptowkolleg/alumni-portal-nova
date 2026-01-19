<?php

namespace App\Alumni\Enum;

enum ProfileType: string
{

    case STUDENT = 'student';
    case TEACHER = 'teacher';
    case EMPLOYEE = 'employee';

    public static function getAvailableTypes(): array
    {
        return [
            self::STUDENT->value => 'Lernende',
            self::TEACHER->value => 'Lehrkräfte',
            self::EMPLOYEE->value => 'Angestellte',
        ];
    }

    public function label(): string
    {
        return match ($this) {
            self::STUDENT => 'Lernende',
            self::TEACHER => 'Lehrkräfte',
            self::EMPLOYEE => 'Angestellte',
        };
    }

}