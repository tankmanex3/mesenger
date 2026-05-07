<?php
session_start();
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/_helpers.php";

try {
$meId = require_login();

$sql = "
SELECT
  u.id AS user_id,
  u.username,
  u.display_name,
  m.body AS last_text,
  m.created_at AS last_at
FROM conversations c
JOIN users u
  ON u.id = (CASE WHEN c.user_a = ? THEN c.user_b ELSE c.user_a END)
LEFT JOIN messages m
  ON m.id = c.last_message_id
WHERE c.user_a = ? OR c.user_b = ?
ORDER BY COALESCE(m.created_at, c.created_at) DESC
LIMIT 100
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iii", $meId, $meId, $meId);
$stmt->execute();
$res = $stmt->get_result();
$items = [];
while ($row = $res->fetch_assoc()) {
    $items[] = [
        "user_id" => (int)$row['user_id'],
        "username" => $row['username'],
        "display_name" => $row['display_name'],
        "last_text" => $row['last_text'] ?? "",
        "last_at" => $row['last_at'],
    ];
}

json_response(["ok" => true, "items" => $items]);
} catch (Throwable $e) {
    json_response(["ok" => false, "error" => "Error de base de datos. Verifica que importaste `sql/schema.sql` correctamente."], 500);
}
