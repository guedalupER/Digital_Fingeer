<?php
include '../../conexion.php';

$usuario = null;
$mensaje = "";
if (isset($_GET['mensaje'])) {
    $mensaje = htmlspecialchars($_GET['mensaje']);
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['matricula']) && !isset($_POST['eliminar'])) {
    $matricula = $conn->real_escape_string($_POST['matricula']);

    $sql = "SELECT * FROM usuarios WHERE matricula_o_numero_empleado = '$matricula'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $usuario = $result->fetch_assoc();
    } else {
        $mensaje = "No se encontró usuario con la matrícula $matricula";
    }
}


$conn->close();
?>



<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>DFA- Eliminar Usuario</title>
  <link rel="stylesheet" href="../../css/styles.css" />
    <link rel="stylesheet" href="../../css/styles_Formularios.css" />
  <link rel="icon" type="image/jpeg" href="../../DFA_IMG/logo.png" />
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Ultra&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Yinmar&display=swap" rel="stylesheet">
<!-- Estilos y scripts de Toastr -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> <!-- jQuery debe ir primero -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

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



  <h2>Eliminar datos de Usuario</h2>
  <div class="form-box">
     
<div class="container">
  <!-- Formulario para buscar usuario -->
  <form method="POST" action="eliminar_usuario.php" class="search-form">
     <div class="form-group">
    <label for="matricula">Buscar por matrícula:</label>

    <input type="text" id="matricula" name="matricula" required placeholder="Ingrese matrícula del usuario" value="<?php echo isset($matricula) ? htmlspecialchars($matricula) : ''; ?>">
    </div>
    <div class="button-group">
<button type="submit" class="button">Buscar</button>
          <button type="button" class="button" onclick="redirigir()">Cancelar</button>
</div>
  </form>

</div>

</div>

<?php if ($usuario): ?>
<!-- Contenedor de usuario a eliminar -->
<div class="container">
<form method="POST" action="eliminar.php" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este usuario?');">
  <input type="hidden" name="eliminar" value="1">
<div class="form-box">
      <img src="../../DFA_IMG/usuario.png" alt="Icono de usuario" class="user-icon">
      <div class="user-data">
        <p>
          <label for="nombre">Nombre:</label>
          <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" readonly>
        </p>
        <p>
          <label for="apellido_paterno">Apellido Paterno:</label>
          <input type="text" id="apellido_paterno" name="apellido_paterno" value="<?php echo htmlspecialchars($usuario['apellido_paterno']); ?>" readonly>
        </p>
        <p>
          <label for="apellido_materno">Apellido Materno:</label>
          <input type="text" id="apellido_materno" name="apellido_materno" value="<?php echo htmlspecialchars($usuario['apellido_materno']); ?>" readonly>
        </p>
        <p>
          <label for="telefono">Teléfono:</label>
          <input type="text" id="telefono" name="telefono" value="<?php echo htmlspecialchars($usuario['telefono']); ?>" readonly>
        </p>
        <p>
          <label for="correo">Correo:</label>
          <input type="text" id="correo" name="correo" value="<?php echo htmlspecialchars($usuario['correo_electronico']); ?>" readonly>
        </p>
        <p>
          <label for="matricula_usuario">Matrícula:</label>
          <input type="text" id="matricula_usuario" name="matricula_usuario" value="<?php echo htmlspecialchars($usuario['matricula_o_numero_empleado']); ?>" readonly>
        </p>
        <!-- Campo oculto para envío al eliminar -->
        <input type="hidden" name="matricula_eliminar" value="<?php echo htmlspecialchars($usuario['matricula_o_numero_empleado']); ?>">
      </div>
    </div>

    <div class="buttons">
    <button type="submit" class="button">Eliminar</button>
              <button type="button" class="button" onclick="redirigir()">Cancelar</button>
    </div>
  </form>
    <img src="../../DFA_IMG/garza1.png" alt="garzaform" class="garzaform" />
</div>
<?php endif; ?>
  <script>
    function redirigir() {
      window.location.href = "../menu.html";
    }
  </script>


<script>
  document.addEventListener("DOMContentLoaded", function () {
    <?php if (!empty($mensaje)) : ?>
      // Verifica que toastr esté disponible antes de llamar
      if (typeof toastr !== "undefined") {
        toastr.error("<?php echo addslashes($mensaje); ?>", "Error", {
              
            timeOut: 5000,
            closeButton: true,
            progressBar: true,
              positionClass: "toast-top-right"
        });
      } else {
        console.error("Toastr no está definido. Verifica que toastr.min.js esté cargado correctamente.");
      }
    <?php endif; ?>
  });
</script>


</body>
</html>
