<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "control_accesosv5";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_errno) {
    error_log("Error de conexión MySQL: " . $conn->connect_error);
    echo json_encode([
        "success" => false,
        "error" => "No se pudo conectar con la base de datos. Verifica el servicio MySQL."
    ]);
    exit;
}
?>
