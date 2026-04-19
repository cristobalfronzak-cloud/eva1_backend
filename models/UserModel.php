<?php

require_once __DIR__ . "/Database.php";

class UserModel {

    public static function getAll() {
        $db = Database::connect();

        $stmt = $db->query("SELECT * FROM usuarios");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function create($data) {
        $db = Database::connect();

        $stmt = $db->prepare("INSERT INTO usuarios (nombre, correo) VALUES (?, ?)");

        $stmt->execute([
            $data["nombre"],
            $data["correo"]
        ]);

        return ["message" => "Usuario creado"];
    }

    public static function update($id, $data) {
        $db = Database::connect();

        $stmt = $db->prepare("UPDATE usuarios SET nombre = ?, correo = ? WHERE id = ?");

        $stmt->execute([
            $data["nombre"],
            $data["correo"],
            $id
        ]);

        return ["message" => "Usuario actualizado"];
    }

    public static function delete($id) {
        $db = Database::connect();

        $stmt = $db->prepare("DELETE FROM usuarios WHERE id = ?");

        $stmt->execute([$id]);

        return ["message" => "Usuario eliminado"];
    }
}