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

function checkPassword(string $password): string
{
    $score = 0;
    $hasLower = false;
    $hasUpper = false;
    $hasDigit = false;
    $hasSpecial = false;
    
    if (strlen($password) >= 8) {
        $score++;
    }
    
    foreach (str_split($password) as $char) {
        if (!$hasLower && $char >= 'a' && $char <= 'z') {
            $hasLower = true;
            $score++;
        }
        
        if (!$hasUpper && $char >= 'A' && $char <= 'Z') {
            $hasUpper = true;
            $score++;
        }
        
        if (!$hasDigit && $char >= '0' && $char <= '9') {
            $hasDigit = true;
            $score++;
        }
        
        if (!$hasSpecial && str_contains(SPECIAL, $char)) {
            $hasSpecial = true;
            $score++;
        }
        
        if ($hasLower && $hasUpper && $hasDigit && $hasSpecial) {
            break;
        }
    }
    
    $verdict = match (true) {   
        $score >= 0 && $score <= 2 => 'Слабый',
        $score === 3 => 'Средний',
        $score === 4 => 'Надёжный',
        $score === 5 => 'Очень надёжный',
    };
    
    return "{$verdict} пароль (оценка {$score} из 5)";
}