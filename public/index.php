<?php
declare(strict_types=1);

use AeroOps\Controllers\DashboardController;

spl_autoload_register(static function (string $class): void {
    $prefix = 'AeroOps\\';
    if (!str_starts_with($class, $prefix)) return;
    $relative = substr($class, strlen($prefix));
    $file = __DIR__ . '/../app/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) require $file;
});

$app = require __DIR__ . '/../config/app.php';
date_default_timezone_set($app['timezone'] ?? 'UTC');

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if ($path === '/' || $path === '/index.php') {
    (new DashboardController())->index();
    exit;
}

http_response_code(404);
require __DIR__ . '/../app/Views/layouts/header.php';
echo '<main class="container"><div class="empty-state"><h1>Page not found</h1><p>The requested AeroOps page does not exist yet.</p><a href="/">Return to dashboard</a></div></main>';
require __DIR__ . '/../app/Views/layouts/footer.php';
