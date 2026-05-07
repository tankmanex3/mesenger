<?php

// Conexión a BD (basada en el código proporcionado).
$Servidor = "localhost";
$Usuario = "root";
$password = "";
$BaseDeDatos = "bd_usuarios";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// crear conexion
$conn = new mysqli($Servidor, $Usuario, $password, $BaseDeDatos);

// verificar conexion
if ($conn->connect_error) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(["ok" => false, "error" => "Conexion fallida: " . $conn->connect_error]);
    exit;
}

$conn->set_charset("utf8mb4");

?>
