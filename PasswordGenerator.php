<?php
namespace hexlet\code;

const LOWERCASE = 'abcdefghijklmnopqrstuvwxyz';
const UPPERCASE = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
const DIGITS = '0123456789';

function generatePassword(int $length, bool $useUppercase = true, bool $useDigits = true): string
{
    $alphabet = LOWERCASE;
    if ($useUppercase) {
        $alphabet .= UPPERCASE;
    }
    if ($useDigits) {
        $alphabet .= DIGITS;
    }
    $result = "";
    for ($i = 0; $i < $length; $i++) {
        $index = $i % strlen($alphabet);
        $result .= $alphabet[$index];
    }
    return $result;
}