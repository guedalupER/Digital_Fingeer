<?php
declare(strict_types=1);
require_once __DIR__ . '/Encriptar.php';
require_once __DIR__ . '/../conexion.php';

$usuario = trim($_POST['usuario'] ?? '');
$plain   = (string)($_POST['contrasena'] ?? '');

if ($usuario === '' || $plain === '') { exit('Faltan datos'); }

$hash = hash_password($plain);

$stmt = $conn->prepare("INSERT INTO administrador (usuario, contrasena) VALUES (?, ?)");
$stmt->bind_param("ss", $usuario, $hash);
$stmt->execute();
$stmt->close();

echo "Admin creado.";
