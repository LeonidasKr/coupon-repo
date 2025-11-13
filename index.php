<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/config/Auth.php';
require_once __DIR__ . '/controllers/CouponController.php';
require_once __DIR__ . '/models/CouponModel.php';

header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, X-API-Key");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit(0);

// --- Database & Auth ---
$db = (new Database())->getConnection();
$auth = new Auth($db);

// --- Auth check ---
$apiKey = $_SERVER['HTTP_X_API_KEY'] ?? null;
if (!$auth->checkApiKey($apiKey)) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// --- Routing ---
$method = $_SERVER['REQUEST_METHOD'];
$uri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$parts = explode('/', $uri);

// ищем, где начинается "api"
$apiIndex = array_search('api', $parts);
if ($apiIndex === false || !isset($parts[$apiIndex + 1])) {
    http_response_code(404);
    echo json_encode(['error' => 'Not Found']);
    exit;
}

$resource = $parts[$apiIndex + 1];
$id = $parts[$apiIndex + 2] ?? null; // <-- правильный способ

// проверяем, что ресурс — "coupons"
if ($resource !== 'coupons') {
    http_response_code(404);
    echo json_encode(['error' => 'Not Found']);
    exit;
}

// --- Input ---
$input = json_decode(file_get_contents('php://input'), true) ?? [];

// --- Controller ---
$model = new CouponModel($db);
$controller = new CouponController($model);

try {
    $result = $controller->handle($method, $id, $input);
    http_response_code(($method === 'POST') ? 201 : 200);
    echo json_encode(['data' => $result], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    $code = $e->getCode() ?: 500;
    http_response_code($code);
    echo json_encode(['error' => $e->getMessage()]);
}
