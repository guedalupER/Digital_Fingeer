<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/Encriptar.php';
require_once __DIR__ . '/../conexion.php';

$usuario = $_SESSION['usuario'] ?? '';          // o llega por POST si editas a otro
$nueva   = (string)($_POST['nueva_contrasena'] ?? '');

if ($usuario === '' || $nueva === '') { exit('Faltan datos'); }

$hash = hash_password($nueva);

$stmt = $conn->prepare("UPDATE administrador SET contrasena=? WHERE usuario=?");
$stmt->bind_param("ss", $hash, $usuario);
$stmt->execute();
$stmt->close();

echo "Contraseña actualizada.";
