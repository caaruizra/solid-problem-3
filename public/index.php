<?php
declare(strict_types=1);

require __DIR__ . '/../src/autoload.php';

use Hospital\Controllers\AppointmentController;
use Hospital\Services\AppointmentService;

$config = require __DIR__ . '/../config/config.php';

// Permite alternar repositorio desde query param
if (isset($_GET['repo'])) {
    $config['repository'] = ($_GET['repo'] === 'legacy') ? 'legacy' : 'file';
}

$service = new AppointmentService($config);
$controller = new AppointmentController($service);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET' && $path === '/') {
    $controller->home();
    exit;
}

if ($method === 'POST' && $path === '/schedule') {
    $controller->schedule();
    exit;
}

if ($method === 'POST' && $path === '/cancel') {
    $controller->cancel();
    exit;
}

http_response_code(404);
echo "Not Found";
