<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('This script can only be run from the command line.');
}

$config = require __DIR__ . '/../config.php';

$pdo = new PDO('sqlite:' . $config['db_path']);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->beginTransaction();
$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));   // створюємо таблицю
$pdo->exec(file_get_contents(__DIR__ . '/seed.sql'));     // наповнюємо даними
$pdo->commit();

$count = $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();

echo 'Database ready: ' . $config['db_path'] . PHP_EOL;
echo 'Rows in products: ' . $count . PHP_EOL;