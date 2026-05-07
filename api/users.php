<?php
session_start();
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/_helpers.php";

try {
$meId = require_login();
$search = trim((string)($_GET['search'] ?? ''));
if (strlen($search) < 1) json_response(["ok" => true, "items" => []]);

$like = "%" . $search . "%";
$stmt = $conn->prepare("
    SELECT id, username, display_name
    FROM users
    WHERE id <> ?
      AND (username LIKE ? OR display_name LIKE ?)
    ORDER BY display_name ASC
    LIMIT 30
");
$stmt->bind_param("iss", $meId, $like, $like);
$stmt->execute();
$res = $stmt->get_result();
$items = [];
while ($row = $res->fetch_assoc()) {
    $items[] = [
        "user_id" => (int)$row['id'],
        "username" => $row['username'],
        "display_name" => $row['display_name'],
        "last_text" => "Enviar mensaje…",
        "last_at" => null
    ];
}

json_response(["ok" => true, "items" => $items]);
} catch (Throwable $e) {
    json_response(["ok" => false, "error" => "Error de base de datos. Verifica que importaste `sql/schema.sql` correctamente."], 500);
}
