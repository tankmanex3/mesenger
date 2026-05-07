<?php
session_start();
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/_helpers.php";

try {
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(["ok" => false, "error" => "Método no permitido."], 405);
}

$body = read_json_body();
$username = normalize_username($body['username'] ?? '');
$passwordPlain = (string)($body['password'] ?? '');

if (!$username || !$passwordPlain) json_response(["ok" => false, "error" => "Faltan datos."], 400);

$stmt = $conn->prepare("SELECT id, username, display_name, password_hash FROM users WHERE username = ? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$res = $stmt->get_result();
$row = $res ? $res->fetch_assoc() : null;
if (!$row) json_response(["ok" => false, "error" => "Credenciales inválidas."], 401);

if (!password_verify($passwordPlain, $row['password_hash'])) {
    json_response(["ok" => false, "error" => "Credenciales inválidas."], 401);
}

$_SESSION['user_id'] = (int)$row['id'];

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
