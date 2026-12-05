<?php
// backend/public/index.php — єдина точка входу API (front controller).
// Запуск із кореня проєкту:  php -S localhost:8000 -t backend/public backend/public/index.php

// Вбудований сервер PHP: якщо файл існує (наприклад, зображення img/*.jpg) — віддаємо його як є
if (PHP_SAPI === 'cli-server') {
    $static = __DIR__ . rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
    if (is_file($static)) {
        return false;
    }
}

require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/ProductRepository.php';

$config = require __DIR__ . '/../config.php';

// ---------- допоміжні функції ----------

/** Віддає дані у форматі JSON і завершує скрипт. */
function respond($data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
    exit;
}

/** Безпечно читає текстовий параметр із рядка запиту (?category=...). */
function param(string $name): string
{
    $value = $_GET[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

// ---------- CORS: дозволяємо фронтенду (інший порт) читати відповіді ----------
header('Access-Control-Allow-Origin: ' . $config['cors_origin']);
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method === 'OPTIONS') {            // «розвідувальний» preflight-запит браузера
    http_response_code(204);
    exit;
}
if ($method !== 'GET') {                // API лише для читання
    header('Allow: GET, OPTIONS');
    respond(['error' => 'Method not allowed'], 405);
}

// ---------- маршрут запиту ----------
$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));

// Якщо API лежить у підпапці (Apache/XAMPP: /autolux-vue/backend/public) — відрізаємо її
$script   = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$basePath = '';
if (PHP_SAPI !== 'cli-server' && basename($script) === 'index.php') {
    $basePath = rtrim(str_replace('\\', '/', dirname($script)), '/');
    if ($basePath !== '' && strpos($path, $basePath) === 0) {
        $path = substr($path, strlen($basePath));
    }
}
$path = '/' . trim($path, '/');         // завжди вигляду '/api/products'

// Адреса, з якої браузер забиратиме фото (backend/public/img/...)
$origin = rtrim($config['base_url'], '/');
if ($origin === '') {
    $https  = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $origin = ($https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $basePath;
}

try {
    // Коротка довідка про API
    if ($path === '/' || $path === '/api') {
        respond([
            'name'      => 'AutoLux API',
            'endpoints' => [
                'GET /api/products?category=Седан&q=audi',
                'GET /api/products/{id}',
                'GET /api/categories',
            ],
        ]);
    }

    $products = new ProductRepository(Database::connect($config), $origin . '/');

    if ($path === '/api/products') {
        respond($products->all(param('category'), param('q')));
    }

    if ($path === '/api/categories') {
        respond($products->categories());
    }

    if (preg_match('#^/api/products/([A-Za-z0-9_-]+)$#', $path, $m)) {
        $product = $products->find($m[1]);
        if ($product === null) {
            respond(['error' => 'Product not found'], 404);
        }
        respond($product);
    }

    respond(['error' => 'Not found'], 404);
} catch (Throwable $e) {
    error_log('[AutoLux API] ' . $e->getMessage());

    $body = ['error' => 'Internal server error'];
    if (!empty($config['debug'])) {
        $body['details'] = $e->getMessage();
    }
    respond($body, 500);
}