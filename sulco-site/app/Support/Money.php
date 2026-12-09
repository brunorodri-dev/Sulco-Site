<?php

namespace App\Support;

class Money
{
    public static function brl(float $value): string
    {
        return 'R$ '.number_format($value, 2, ',', '.');
    }
}
