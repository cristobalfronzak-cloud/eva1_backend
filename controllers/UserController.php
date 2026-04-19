<?php

require_once __DIR__ . "/../models/UserModel.php";

class UserController {

    public static function getAll() {
        $users = UserModel::getAll();
        header("Content-Type: application/json");
        echo json_encode($users);
    }

    public static function create() {
        $data = json_decode(file_get_contents("php://input"), true);
        $user = UserModel::create($data);
        header("Content-Type: application/json");
        echo json_encode($user);
    }

    public static function update($id) {
        $data = json_decode(file_get_contents("php://input"), true);
        $user = UserModel::update($id, $data);
        header("Content-Type: application/json");
        echo json_encode($user);
    }

    public static function delete($id) {
        $result = UserModel::delete($id);
        header("Content-Type: application/json");
        echo json_encode($result);
    }
}