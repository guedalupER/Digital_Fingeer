<?php
// concedido_visitante.php - solo muestra mensaje de acceso concedido
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Acceso Concedido - Digital Finger Access</title>
  <link rel="icon" type="image/jpeg" href="../../DFA_IMG/logo.png" />
  <link rel="stylesheet" href="../../css/styles.css" />
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{margin:0;font-family:'Cinzel',serif;background:linear-gradient(to bottom,#fff 0,#fff 60%,#fff 80%,#FFB800 100%);text-align:center}
    .acceso{font-size:50px;color:#FFB800;margin-top:10px;text-shadow:2px 2px 4px black}
    .info{font-size:18px;margin:15px 0;color:#333; padding: 0 20px;}
  </style>
</head>
<body>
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

  <h2 class="acceso">ACCESO CONCEDIDO</h2>
  
  <div class="info">
    <p><strong>¡Acceso registrado correctamente!</strong></p>
    <p>Revisa tu correo electrónico para obtener el código QR de salida.</p>
    <p>Escanea ese QR cuando salgas del edificio para registrar tu salida.</p>
  </div>

  <script>
    // Redirigir al inicio después de 5 segundos
    setTimeout(function() {
      window.location.href = "../../Usuarios/Acceso/index.html";
    }, 5000);
  </script>
</body>
</html>