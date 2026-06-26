<?php

require_once __DIR__ . '/PasswordGenerator.php';

use function hexlet\code\generatePassword;

// Готовый помощник: печатает значение и переносит строку.
function println(string $value): void
{
    echo $value . PHP_EOL;
}

println(generatePassword(5));
println(generatePassword(30));
println(generatePassword(30, useUppercase: false, useDigits: false));
println(generatePassword(70, useSpecial: true));