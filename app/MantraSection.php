<?php

namespace App;

enum MantraSection: string
{
    case Open = 'open';
    case Dharani = 'dharani';
    case Transmission = 'transmission';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Open to all: Core Sutric Dhāraṇīs',
            self::Dharani => 'Dharani from the sutras',
            self::Transmission => 'Practices that may require transmission',
        };
    }

    public function introduction(): string
    {
        return match ($this) {
            self::Open => 'These basic sutric dhāraṇīs are open to all. They are drawn primarily from the sutras. You may also use whatever text you practice regularly.',
            self::Dharani => 'Dharani found in the sutras are open to all. You may recite them for the benefit of yourself and others.',
            self::Transmission => 'These mantras may require empowerment, reading transmission, or instruction from a qualified teacher. Please follow the guidance of your lineage. Recorded videos, when offered, are not a substitute for that transmission.',
        };
    }
}
