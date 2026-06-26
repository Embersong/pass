<?php

require_once __DIR__ . '/PasswordGenerator.php';

use function hexlet\code\generatePassword;

// Готовый помощник: печатает значение и переносит строку.
function println(string $value): void
{
    echo $value . PHP_EOL;
}

println(generatePassword(8, 1));
println(generatePassword(12, 123));
println(generatePassword(12, 123, useSpecial: true));
println(generatePassword(8, 1, useUppercase: false, useDigits: false));

println(generatePassword(-3, 42));
println(var_export(generatePassword(8, 0) === generatePassword(8, 1), true));
println(var_export(generatePassword(8, -42) === generatePassword(8, 42), true));