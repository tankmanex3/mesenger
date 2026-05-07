<?php
session_start();
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/_helpers.php";

try {
$meId = require_login();

function ensure_conversation($conn, $meId, $otherId) {
    $a = min($meId, $otherId);
    $b = max($meId, $otherId);

    $stmt = $conn->prepare("SELECT id FROM conversations WHERE user_a = ? AND user_b = ? LIMIT 1");
    $stmt->bind_param("ii", $a, $b);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res ? $res->fetch_assoc() : null;
    if ($row) return (int)$row['id'];

    $stmt = $conn->prepare("INSERT INTO conversations (user_a, user_b) VALUES (?, ?)");
    $stmt->bind_param("ii", $a, $b);
    if (!$stmt->execute()) return null;

    return (int)$conn->insert_id;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $otherId = (int)($_GET['user_id'] ?? 0);
    if ($otherId <= 0) json_response(["ok" => false, "error" => "user_id requerido."], 400);
    if ($otherId === $meId) json_response(["ok" => true, "items" => []]);

    $stmt = $conn->prepare("SELECT id FROM users WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $otherId);
    $stmt->execute();
    $res = $stmt->get_result();
    if (!$res || !$res->fetch_assoc()) json_response(["ok" => false, "error" => "El usuario no existe."], 404);

    $convId = ensure_conversation($conn, $meId, $otherId);
    if (!$convId) json_response(["ok" => true, "items" => []]);

    $stmt = $conn->prepare("
      SELECT id, conversation_id, sender_id, receiver_id, body, created_at
      FROM messages
      WHERE conversation_id = ?
      ORDER BY id ASC
      LIMIT 500
    ");
    $stmt->bind_param("i", $convId);
    $stmt->execute();
    $res = $stmt->get_result();
    $items = [];
    while ($row = $res->fetch_assoc()) {
        $items[] = [
            "id" => (int)$row['id'],
            "conversation_id" => (int)$row['conversation_id'],
            "sender_id" => (int)$row['sender_id'],
            "receiver_id" => (int)$row['receiver_id'],
            "body" => $row['body'],
            "created_at" => $row['created_at'],
        ];
    }
    json_response(["ok" => true, "items" => $items]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $body = read_json_body();
    $toUserId = (int)($body['to_user_id'] ?? 0);
    $text = trim((string)($body['text'] ?? ''));

    if ($toUserId <= 0) json_response(["ok" => false, "error" => "to_user_id requerido."], 400);
    if ($toUserId === $meId) json_response(["ok" => false, "error" => "No puedes enviarte mensajes a ti mismo."], 400);
    if ($text === '' || strlen($text) > 2000) json_response(["ok" => false, "error" => "Mensaje inválido."], 400);

    $stmt = $conn->prepare("SELECT id FROM users WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $toUserId);
    $stmt->execute();
    $res = $stmt->get_result();
    if (!$res || !$res->fetch_assoc()) json_response(["ok" => false, "error" => "Solo puedes enviar a cuentas existentes."], 404);

    $convId = ensure_conversation($conn, $meId, $toUserId);
    if (!$convId) json_response(["ok" => false, "error" => "No se pudo crear la conversación."], 500);

    $stmt = $conn->prepare("INSERT INTO messages (conversation_id, sender_id, receiver_id, body) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiis", $convId, $meId, $toUserId, $text);
    if (!$stmt->execute()) json_response(["ok" => false, "error" => "No se pudo guardar el mensaje."], 500);

    $msgId = (int)$conn->insert_id;
    $stmt = $conn->prepare("UPDATE conversations SET last_message_id = ? WHERE id = ?");
    $stmt->bind_param("ii", $msgId, $convId);
    $stmt->execute();

    json_response(["ok" => true], 201);
}

json_response(["ok" => false, "error" => "Método no permitido."], 405);
} catch (Throwable $e) {
    json_response(["ok" => false, "error" => "Error de base de datos. Verifica que importaste `sql/schema.sql` correctamente."], 500);
}
