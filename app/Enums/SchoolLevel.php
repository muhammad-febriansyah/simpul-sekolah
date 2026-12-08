<?php

namespace App\Enums;

enum SchoolLevel: string
{
    case Playgroup = 'playgroup';
    case Tk = 'tk';
    case Sd = 'sd';
    case Smp = 'smp';
    case Sma = 'sma';

    public function label(): string
    {
        return match ($this) {
            self::Playgroup => 'Playgroup (PG)',
            self::Tk => 'Taman Kanak-Kanak (TK)',
            self::Sd => 'Sekolah Dasar (SD)',
            self::Smp => 'Sekolah Menengah Pertama (SMP)',
            self::Sma => 'Sekolah Menengah Atas (SMA)',
        };
    }

    public function shortLabel(): string
    {
        return match ($this) {
            self::Playgroup => 'PG',
            self::Tk => 'TK',
            self::Sd => 'SD',
            self::Smp => 'SMP',
            self::Sma => 'SMA',
        };
    }
}
