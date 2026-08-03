<!DOCTYPE html>

<html lang="es">

<head>

  <meta charset="UTF-8">
  <title>DFA- Registro_Trabajador</title>
   <link rel="stylesheet" href="../../css/styles.css" />
  <link rel="stylesheet" href="../../css/styles_Formularios.css" />
  <link rel="icon" type="image/jpeg" href="../../DFA_IMG/logo.png" />
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Ultra&display=swap" rel="stylesheet">
  <!-- En el <head> de tu HTML -->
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


  <h2>Trabajador</h2>

      <form action="procesar_pase.php" method="POST" class="form-box">

        <div class="form-group">
          <label for="nombre">No. empleado:</label>
          <input type="text" id="Matricula" name="Matricula" required pattern="[0-9]{5}" title="Solo números, máximo 5 dígitos">
        </div>
        <div class="form-group">
        

          <label for="nombre">Nombre:</label>
          <input type="text" id="nombre" name="nombre" required pattern="^([A-ZÁÉÍÓÚÑ][a-záéíóúñ]+)(\s[A-ZÁÉÍÓÚÑ][a-záéíóúñ]+)*$" title="Cada palabra debe comenzar con mayúscula, solo letras y espacios">
        </div>

        <div class="form-group">
          <label for="apellido_paterno">Apellido Paterno:</label>
          <input type="text" id="apellido_paterno" name="apellido_paterno" required pattern="^([A-ZÁÉÍÓÚÑ][a-záéíóúñ]+)(\s[A-ZÁÉÍÓÚÑ][a-záéíóúñ]+)*$" title="Cada palabra debe comenzar con mayúscula, solo letras y espacios">
        </div>

        <div class="form-group">
          <label for="apellido_materno">Apellido Materno:</label>
          <input type="text" id="apellido_materno" name="apellido_materno" required pattern="^([A-ZÁÉÍÓÚÑ][a-záéíóúñ]+)(\s[A-ZÁÉÍÓÚÑ][a-záéíóúñ]+)*$" title="Cada palabra debe comenzar con mayúscula, solo letras y espacios">
        </div>

        <div class="form-group">
          <label for="adscripcion">Adscripción:</label>
          <select id="adscripcion" name="adscripcion" required>
            <option value="">Seleccione una opción</option>
            <?php
              // Conexión a la base de datos sistemahuellas
          include  '../../conexion.php';
              $sql = "SELECT id, nombre_carrera FROM adscripcion";
              $result = $conn->query($sql);

              if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                  echo '<option value="' . $row["id"] . '">' . $row["nombre_carrera"] . '</option>';
                }
              } else {
                echo '<option value="">No hay datos disponibles</option>';
              }

              $conn->close();
            ?>
          </select>
        </div>

        <div class="form-group">
          <label for="telefono">No.Teléfono:</label>
          <input type="tel" id="telefono" name="telefono" required pattern="[0-9]{10}" title="Debe contener exactamente 10 dígitos">
        </div>

        <div class="form-group">
          <label for="correo">Correo electrónico:</label>
          <input type="email" id="correo" name="correo" required title="Debe ingresar un correo válido">
        </div>

        <!-- Contenedor para los botones -->
        <div class="button-group">
          <button class="button" type="submit">Guardar</button>
          <button class="button" type="button" onclick="redirigir()">Cancelar</button>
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

  <?php if (isset($_GET['mensaje']) && isset($_GET['tipo'])): ?>
    <script>
      $(document).ready(function() {
        toastr.options = {
          "closeButton": true,
          "progressBar": true,
          "positionClass": "toast-top-right",  // Puedes cambiarlo a "toast-top-center", etc.
          "timeOut": "3000"
        };
        toastr["<?= $_GET['tipo'] ?>"]("<?= urldecode($_GET['mensaje']) ?>");
      });
    </script>
  <?php endif; ?>
    <img src="../../DFA_IMG/garza1.png" alt="garzaform" class="garzaform" />
</body>

</html>