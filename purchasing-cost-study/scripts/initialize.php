<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$envFile = $root.'/.env';
$sqliteFile = $root.'/database/database.sqlite';

if (!file_exists($envFile) && !copy($root.'/.env.example', $envFile)) {
    throw new RuntimeException('Gagal membuat .env.');
}
if (!file_exists($sqliteFile) && !touch($sqliteFile)) {
    throw new RuntimeException('Gagal membuat database SQLite.');
}

$environment = file_get_contents($envFile);
if (preg_match('/^APP_KEY=[ \t]*$/m', str_replace("\r", '', $environment))) {
    $key = 'base64:'.base64_encode(random_bytes(32));
    $environment = preg_replace('/^APP_KEY=[ \t]*/m', 'APP_KEY='.$key, $environment, 1);
    if (file_put_contents($envFile, $environment, LOCK_EX) === false) {
        throw new RuntimeException('Gagal menulis APP_KEY.');
    }
}
