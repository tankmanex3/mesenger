<?php

function json_response($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

function read_json_body() {
    $raw = file_get_contents('php://input');
    if (!$raw) return [];
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        json_response(["ok" => false, "error" => "JSON inválido."], 400);
    }
    return $data;
}

function require_login() {
    if (!isset($_SESSION['user_id'])) {
        json_response(["ok" => false, "error" => "No autenticado."], 401);
    }
    return (int)$_SESSION['user_id'];
}

function normalize_username($u) {
    $u = trim((string)$u);
    $u = preg_replace('/\s+/', '', $u);
    return strtolower($u);
}

function validate_username($u) {
    if (strlen($u) < 3 || strlen($u) > 50) return "El usuario debe tener 3-50 caracteres.";
    if (!preg_match('/^[a-z0-9_\\.]+$/', $u)) return "Usuario inválido. Usa letras, números, _ o .";
    return null;
}

function validate_password($p) {
    if (strlen($p) < 6) return "La contraseña debe tener mínimo 6 caracteres.";
    if (strlen($p) > 72) return "La contraseña es demasiado larga.";
    return null;
}

function validate_display_name($n) {
    $n = trim((string)$n);
    if (strlen($n) < 2 || strlen($n) > 60) return "Nombre a mostrar inválido (2-60).";
    return null;
}

?>

