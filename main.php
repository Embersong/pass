<?php

require_once __DIR__ . '/PasswordGenerator.php';

use function hexlet\code\generatePassword;
use function hexlet\code\checkPassword;

// Готовый помощник: печатает значение и переносит строку.
function println(string $value): void
{
    echo $value . PHP_EOL;
}

println(checkPassword('abc'));
println(checkPassword('abcdefgh'));
println(checkPassword('abcdef1234'));
println(checkPassword('Abcdef1234'));
println(checkPassword('Abcdef123!'));


println(checkPassword(generatePassword(12, 123))) ;                              // => "Надёжный пароль (оценка 4 из 5)"
println(checkPassword(generatePassword(12, 123, useSpecial: true)))  ;           // => "Очень надёжный пароль (оценка 5 из 5)"
println(checkPassword(generatePassword(8, 1, useUppercase: false, useDigits: false)));// => "Слабый пароль (оценка 2 из 5)"