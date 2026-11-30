<?php

namespace App\Support;

class Iso
{
    public static function format($date): ?string
    {
        return $date?->copy()->utc()->format('Y-m-d\TH:i:s.v\Z');
    }
}