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
$displayName = trim((string)($body['displayName'] ?? ''));
$passwordPlain = (string)($body['password'] ?? '');

if ($err = validate_username($username)) json_response(["ok" => false, "error" => $err], 400);
if ($err = validate_display_name($displayName)) json_response(["ok" => false, "error" => $err], 400);
if ($err = validate_password($passwordPlain)) json_response(["ok" => false, "error" => $err], 400);

$hash = password_hash($passwordPlain, PASSWORD_BCRYPT);
if (!$hash) json_response(["ok" => false, "error" => "No se pudo generar hash."], 500);

$stmt = $conn->prepare("INSERT INTO users (username, display_name, password_hash) VALUES (?, ?, ?)");
if (!$stmt) json_response(["ok" => false, "error" => "Error preparando consulta."], 500);
$stmt->bind_param("sss", $username, $displayName, $hash);
if (!$stmt->execute()) {
    if ($conn->errno === 1062) {
        json_response(["ok" => false, "error" => "Ese usuario ya existe."], 409);
    }
    json_response(["ok" => false, "error" => "No se pudo crear la cuenta."], 500);
}

json_response(["ok" => true], 201);
} catch (Throwable $e) {
    json_response(["ok" => false, "error" => "Error de base de datos. Verifica que importaste `sql/schema.sql` (y que la columna `display_name` exista)."], 500);
}
