<?php
header('Content-Type: application/json; charset=utf-8');
echo json_encode([
  "ok" => true,
  "message" => "API Mesenger activa. Usa /api/me.php, /api/login.php, /api/register.php, /api/conversations.php, /api/messages.php"
]);

