<?php

namespace App\Enums;

enum ColorDeposicion: string
{
    case Amarilla = 'Amarilla';
    case Negra = 'Negra';
    case Verde = 'Verde';
    case Arcilla = 'Arcilla';
    case Roja = 'Roja';
    case Marron = 'Marron';
    case Marron_claro = 'Marron_claro';

    public function label(): string
    {
        return match ($this) {
            self::Amarilla => 'Amarilla',
            self::Negra => 'Negra',
            self::Verde => 'Verde',
            self::Arcilla => 'Arcilla',
            self::Roja => 'Roja',
            self::Marron => 'Marrón',
            self::Marron_claro => 'Marrón claro',
        };
    }

    public function hex(): string
    {
        return match ($this) {
            self::Amarilla => '#eab308',
            self::Negra => '#1f2937',
            self::Verde => '#16a34a',
            self::Arcilla => '#d6c7a1',
            self::Roja => '#dc2626',
            self::Marron => '#78350f',
            self::Marron_claro => '#b45309',
        };
    }
}
