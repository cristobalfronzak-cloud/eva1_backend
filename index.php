<?php

$request = $_SERVER['REQUEST_URI'];

$request = str_replace("/eva1_backend/index.php", "", $request);
$request = trim($request, "/");

$method = $_SERVER['REQUEST_METHOD'];

require_once "controllers/UserController.php";

if ($request == "usuarios" && $method == "GET") {
    UserController::getAll();
    exit;
}

if ($request == "usuarios" && $method == "POST") {
    UserController::create();
    exit;
}

if (preg_match("/^usuarios\/(\d+)$/", $request, $matches)) {
    $id = (int)$matches[1];

    if ($method == "PUT") {
        UserController::update($id);
        exit;
    }

    if ($method == "DELETE") {
        UserController::delete($id);
        exit;
    }
}

echo "Ruta no encontrada";