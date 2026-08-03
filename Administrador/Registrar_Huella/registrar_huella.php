<?php
//Conexion bd
include '../../conexion.php';

//buscar usuarios
$sql = "SELECT id_usuario, nombre, apellido_paterno, apellido_materno FROM usuarios";
$result = $conn->query($sql);
?>
<!--INTERFAZ-->
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>DFA- Registrar huella</title>
  <link rel="stylesheet" href="../../css/styles.css" />
    <link rel="stylesheet" href="../../css/styles_Formularios.css" />
  <link rel="icon" type="image/jpeg" href="../../DFA_IMG/logo.png" />
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Ultra&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Yinmar&display=swap" rel="stylesheet">
</head>
<body>
  <div class="sub-header"></div>
  <div class="header">
    <h1>Digital Finger Access V2</h1>
  </div>
  <div class="sub-header">UATX</div>
  <div class="background-garza"></div>

  <div class="main-content">
    <img src="../../DFA_IMG/escudo_uatx.png" alt="Escudo" class="logo" />
    <img src="../../DFA_IMG/escudo2.png" alt="FCByT" class="fcbiyt" />

  
    <h2>Registrar Huellas</h2>

    <?php if (isset($_GET['mensaje'])): ?>
      <div class="mensaje-exito">
        <div class="icono">✔</div>
        <div class="texto"><?= htmlspecialchars($_GET['mensaje']) ?></div>
      </div>
    <?php endif; ?>

    <!-- FORMULARIO ENCUADRADO CON ESTILO -->
    <div class="form-box">
      <form action="procesar_pasehuella.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
          <label for="usuario">Seleccione un usuario:</label>
          <select name="usuario" id="usuario" required>
              <option value="">-- Seleccione --</option>
              <?php while ($row = $result->fetch_assoc()) {
                  $nombreCompleto = $row['nombre'] . " " . $row['apellido_paterno'] . " " . $row['apellido_materno'];
                  echo "<option value='{$row['id_usuario']}'>{$nombreCompleto}</option>";
              } ?>
          </select>
        </div>

        <div class="form-group">
          <label for="imagen_huella">Seleccionar imagen (.png):</label>
          <input type="file" name="imagen_huella" id="imagen_huella" accept=".png" required>
        </div>

        <!-- BOTONES -->
        <div class="button-group">
          <button type="submit" class="button">Guardar</button>
          <button type="button" class="button" onclick="redirigir()">Cancelar</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function redirigir() {
      window.location.href = "../menu.html";
    }
  </script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <img src="../../DFA_IMG/garza1.png" alt="garzaform" class="garzaform" />
</body>
</html>

<?php $conn->close(); ?>
