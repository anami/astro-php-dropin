<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

$route = $_SERVER['PATH_INFO'] ?? '';

if ($route === '') {
  $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '';
  $route = preg_replace('#^/api/index\.php#', '', $uri);
}

$route = '/' . trim($route, '/');
if ($route === '/') {
  $route = '/';
}

function json_out($data, int $status = 200): void {
  http_response_code($status);
  echo json_encode($data, JSON_UNESCAPED_SLASHES);
  exit;
}

if ($route === '/') {
  json_out([
    "ok" => true,
    "routes" => [
      "/api/index.php/health",
      "/api/index.php/time",
      "/api/index.php/echo?msg=hello"
    ]
  ]);
}

if ($route === '/health') {
  json_out(["ok" => true]);
}

if ($route === '/time') {
  json_out(["iso" => gmdate('c')]);
}

if ($route === '/echo') {
  json_out(["echo" => $_GET['msg'] ?? '']);
}

json_out(["error" => "Not found", "route" => $route], 404);