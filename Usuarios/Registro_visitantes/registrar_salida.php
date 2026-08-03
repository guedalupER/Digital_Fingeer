<?php
require '../../conexion.php';

header('Content-Type: text/html; charset=utf-8');

$mensaje = "";
$tipo = ""; // success, warning o error
$visitante = null;

try {
    // Validar parámetro
    if (!isset($_GET['codigo']) || empty($_GET['codigo'])) {
        throw new Exception("Código QR no proporcionado.");
    }

    $codigoQR = $_GET['codigo'];

    // Primero obtener datos del visitante
    $stmt = $conn->prepare("
        SELECT v.id_visitante, v.nombre, v.apellido_paterno, v.apellido_materno, e.hora_salida
        FROM visitantes v
        LEFT JOIN entradasalidas e ON v.id_visitante = e.id_visitante
        WHERE v.codigo_qr = ?
        ORDER BY e.id_registro DESC LIMIT 1
    ");
    
    $stmt->bind_param("s", $codigoQR);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception("Código QR no válido.");
    }
    
    $visitante = $result->fetch_assoc();
    $stmt->close();

    // Verificar si ya tiene salida registrada
    if ($visitante['hora_salida'] !== null) {
        $mensaje = "Salida ya registrada anteriormente.";
        $tipo = "warning";
    } else {
        // Actualizar la hora de salida
        $stmt = $conn->prepare("
            UPDATE entradasalidas 
            SET hora_salida = NOW() 
            WHERE id_visitante = ? 
            AND hora_salida IS NULL
            ORDER BY id_registro DESC LIMIT 1
        ");

        if (!$stmt) {
            throw new Exception("Error en la consulta: " . $conn->error);
        }

        $stmt->bind_param("i", $visitante['id_visitante']);
        $stmt->execute();
        $affectedRows = $stmt->affected_rows;
        $stmt->close();

        if ($affectedRows > 0) {
            $mensaje = "Salida registrada correctamente. ¡Hasta pronto!";
            $tipo = "success";
        } else {
            $mensaje = "Error al registrar salida.";
            $tipo = "error";
        }
    }

} catch (Exception $e) {
    $mensaje = $e->getMessage();
    $tipo = "error";
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Salida registrada Visitas - Digital Finger Access</title>
  <link rel="icon" type="image/jpeg" href="../../DFA_IMG/logo.png" />
  <link rel="stylesheet" href="../../css/styles.css" />
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body {
      margin: 0;
      font-family: 'Cinzel', serif;
      background: linear-gradient(to bottom, #fff 0, #fff 60%, #fff 80%, #FFB800 100%);
      text-align: center;
    }
    .acceso {
      font-size: 50px;
      color: #FFB800;
      margin-top: 10px;
      text-shadow: 2px 2px 4px black;
    }
    .mensaje {
      font-size: 18px;
      margin: 15px 0;
      color: #333;
    }
    .success { color: green; }
    .warning { color: orange; }
    .error { color: red; }
  </style>
</head>
<body onload="redirigir()">

  <div class="sub-header"></div>
  <div class="header">
    <h1>Digital Finger Access</h1>
  </div>
  <div class="sub-header">
    UATX
  </div>
  <div class="main-content">
    <img src="../../DFA_IMG/escudo_uatx.png" alt="Escudo" class="logo" />
    <img src="../../DFA_IMG/logo_fcbi.png" alt="FCByT" class="fcbiyt" />
  </div>

  <h2 class="acceso">
    <?= ($tipo === "success") ? "SALIDA REGISTRADA" : "ATENCIÓN" ?>
  </h2>

  <div class="mensaje <?= $tipo ?>">
    <p><strong><?= $mensaje ?></strong></p>
    <?php if ($visitante): ?>
      <p>Visitante: <?= htmlspecialchars($visitante['nombre'] . ' ' . $visitante['apellido_paterno'] . ' ' . $visitante['apellido_materno']) ?></p>
    <?php endif; ?>
  </div>

  <script>
    function redirigir() {
      setTimeout(function() {
        window.location.href = "../../Usuarios/Acceso/index.html";
      }, 5000);
    }
  </script>
</body>
</html>