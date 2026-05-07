<?php
session_start();
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/_helpers.php";

try {
$userId = require_login();

$stmt = $conn->prepare("SELECT id, username, display_name FROM users WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $userId);
$stmt->execute();
$res = $stmt->get_result();
$row = $res ? $res->fetch_assoc() : null;
if (!$row) json_response(["ok" => false, "error" => "Usuario no encontrado."], 404);

json_response([
    "ok" => true,
    "user" => [
        "id" => (int)$row['id'],
        "username" => $row['username'],
        "display_name" => $row['display_name'],
    ]
]);
} catch (Throwable $e) {
    json_response(["ok" => false, "error" => "Error de base de datos. Verifica que importaste `sql/schema.sql` correctamente."], 500);
}
