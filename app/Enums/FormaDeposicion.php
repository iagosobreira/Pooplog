<?php

namespace App\Enums;

enum FormaDeposicion: string
{
    case Trozos_duros = 'Trozos_duros';
    case Grumosa = 'Grumosa';
    case Agrietada = 'Agrietada';
    case Ideal = 'Ideal';
    case Blanda = 'Blanda';
    case Pastosa = 'Pastosa';
    case Liquida = 'Liquida';

    public function label(): string
    {
        return match ($this) {
            self::Trozos_duros => 'Trozos duros',
            self::Grumosa => 'Alargada y grumosa',
            self::Agrietada => 'Alargada con grietas',
            self::Ideal => 'Alargada y lisa',
            self::Blanda => 'Trozos blandos',
            self::Pastosa => 'Pastosa',
            self::Liquida => 'Acuosa',
        };
    }

    public function text_images(): string
    {
        return match ($this) {
            self::Trozos_duros => 'tipo1',
            self::Grumosa => 'tipo2',
            self::Agrietada => 'tipo3',
            self::Ideal => 'tipo4',
            self::Blanda => 'tipo5',
            self::Pastosa => 'tipo6',
            self::Liquida => 'tipo7',
        };
    }
}
