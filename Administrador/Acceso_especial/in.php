<?php
$titulo_admin = "Pase Especial"; // Para el encabezado dinámico
$mensaje = "";
$nombre = "";
$motivo = "";

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Crear Pase Temporal</title>
  <link rel="stylesheet" href="../../css/style_login.css">
</head>
<body>

<?php include '../includes/encabezado.php'; ?>
<img src="../../DFA_IMG/garza1.png" class="garza-fondo-eliminar" alt="Garza">

<div class="contenedor-login">
    <form class="formulario-login" action="verificar_nombre.php" method="post">
        <div class="grupo-formulario">
            <label for="Nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" required>
        </div>
        <div class="grupo-formulario"> 
            <label for="Motivo">Motivo:</label>
            <input type="text" id="motivo" name="motivo" required>
        </div>
        <div class="botones-login">
            <button type="submit" class="btn-rojo">CONFIRMAR</button>
        <button class="button" type="button" onclick="redirigir()">Cancelar</button>
      </div>
    </form>
  </div>

  <script>
    function redirigir() {
      window.location.href = "../menu.html";
    }
  </script>