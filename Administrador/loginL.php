<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/Encriptar.php';
require_once __DIR__ . '/../conexion.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405); exit('Método no permitido');
}

$usuario    = trim($_POST['matricula']  ?? '');
$contrasena = (string)($_POST['contrasena'] ?? '');

if ($usuario === '' || $contrasena === '') {
    $_SESSION['login_error'] = 'Completa usuario y contraseña.';
    header('Location: login.php'); exit;
}

$stmt = $conn->prepare("SELECT usuario, contrasena FROM administrador WHERE usuario=? LIMIT 1");
if (!$stmt) { http_response_code(500); exit('Error interno.'); }
$stmt->bind_param("s", $usuario);
$stmt->execute();
$res  = $stmt->get_result();
$row  = $res->fetch_assoc();
$stmt->close();

$ok = false;
if ($row) {
    $valorBD = (string)$row['contrasena'];

    // ¿Ya es hash? (empieza con $2.. bcrypt o $argon2..)
    $yaEsHash = strncmp($valorBD, '$2', 2) === 0 || strncmp($valorBD, '$argon2', 7) === 0;

    if ($yaEsHash) {
        // Caso normal: verificar contra hash
        $ok = password_verify($contrasena, $valorBD);
    } else {
        // Aún está en texto plano → permitir este login si coincide y migrar a hash
        $ok = hash_equals($valorBD, $contrasena);
        if ($ok) {
            $nuevo = hash_password($contrasena);
            if ($upd = $conn->prepare("UPDATE administrador SET contrasena=? WHERE usuario=?")) {
                $upd->bind_param("ss", $nuevo, $usuario);
                $upd->execute();
                $upd->close();
            }
        }
    }
}

if ($ok) {
    session_regenerate_id(true);
    $_SESSION['usuario'] = $usuario;
    header("Location: menu.html"); exit;
}

$_SESSION['login_error'] = 'Usuario o contraseña incorrectos.';
header('Location: login.php'); exit;
