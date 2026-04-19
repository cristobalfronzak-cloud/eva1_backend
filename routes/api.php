<?php

require_once __DIR__ . "/../controllers/HealthController.php";
require_once __DIR__ . "/../controllers/UserController.php";

if ($request == "/api/health" && $method == "GET") {
    HealthController::check();

} elseif ($request == "/api/users" && $method == "GET") {
    UserController::getAll();

} elseif ($request == "/api/users" && $method == "POST") {
    UserController::create();

} elseif (preg_match("#^/api/users/(\d+)$#", $request, $matches) && $method == "PUT") {
    $id = (int)$matches[1];
    UserController::update($id);

} elseif (preg_match("#^/api/users/(\d+)$#", $request, $matches) && $method == "DELETE") {
    $id = (int)$matches[1];
    UserController::delete($id);
} else {
    echo "Ruta no encontrada";
}
