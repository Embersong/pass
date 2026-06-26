<?php
namespace hexlet\code;

const LOWERCASE = 'abcdefghijklmnopqrstuvwxyz';

echo generatePassword(5) . PHP_EOL;

function generatePassword(int $length): string
{
    $alphabet = LOWERCASE;
    $result = "";
    for ($i = 0; $i < $length; $i++) {
        $index = $i % strlen($alphabet);
        $result .= $alphabet[$index];
    }
    return $result;
}