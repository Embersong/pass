<?php
namespace hexlet\code;

const LOWERCASE = 'abcdefghijklmnopqrstuvwxyz';
const UPPERCASE = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
const DIGITS = '0123456789';
const SPECIAL = '!@#$%^&*';

function generatePassword(int $length, int $seed, bool $useUppercase = true, bool $useDigits = true, bool $useSpecial = false): string
{
    $alphabet = LOWERCASE;

    if ($useUppercase) {
        $alphabet .= UPPERCASE;
    }
    if ($useDigits) {
        $alphabet .= DIGITS;
    }
    if ($useSpecial) {
        $alphabet .= SPECIAL;
    }
    
    $current = abs($seed) ?: 1;
    $result = "";
    for ($i = 0; $i < $length; $i++) {
        $current = nextRandom($current);
        $index = $current % strlen($alphabet);
        $result .= $alphabet[$index];
    }
    return $result;
}

function nextRandom(int $number): int
{
    return (16807 * $number) % 2147483647;
}