<?php

if (! function_exists('bn_number')) {
    /**
     * Convert Latin digits in a string/number to Bengali digits.
     */
    function bn_number(string|int|float $value): string
    {
        static $map = ['0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯'];

        return strtr((string) $value, $map);
    }
}
