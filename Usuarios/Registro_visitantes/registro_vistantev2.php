<?php require_once '../../conexion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>DFA- Registro_Visitantes</title>
  <link rel="stylesheet" href="../../css/styles_Formularios.css" />
    <link rel="stylesheet" href="../../css/styles.css" />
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

  <div class="main-content">
    <h2>Pase Temporal</h2>

    <!-- Formulario -->
    <div class="form-box">
      <form id="form-visitante" action="pase_temporalv2_visitante.php" method="POST">

        <div class="form-group">
          <label for="tipo_visitante">Tipo de visitante:</label>
          <select name="tipo_visitante" id="tipo_visitante" required>
            <option value="">Selecciona un tipo</option>
            <option value="frecuente">Frecuente</option>
            <option value="temporal">Temporal</option>
          </select>
        </div>

        <div class="form-group">
          <label for="nombre">Nombre:</label>
          <input type="text" name="nombre" id="nombre" required maxlength="50"
            pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]{2,50}">
        </div>

        <div class="form-group">
          <label for="apellido_paterno">Apellido Paterno:</label>
          <input type="text" name="apellido_paterno" id="apellido_paterno" required maxlength="50"
            pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]{2,50}">
        </div>

        <div class="form-group">
          <label for="apellido_materno">Apellido Materno:</label>
          <input type="text" name="apellido_materno" id="apellido_materno" required maxlength="50"
            pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]{2,50}">
        </div>

        <div class="form-group">
          <label for="lugar_procedencia">Lugar de procedencia:</label>
          <input type="text" name="lugar_procedencia" id="lugar_procedencia" required maxlength="50"
            pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]{2,50}">
        </div>

        <div class="form-group">
          <label for="correo">Correo electrónico:</label>
          <input type="email" id="correo" name="correo" required>
        </div>

        <div class="form-group">
          <label for="motivo_visita">Motivo:</label>
          <input type="text" name="motivo_visita" id="motivo_visita" required maxlength="100">
        </div>

        <div class="form-group">
          <label for="area_destino">Área de destino:</label>
          <select name="area_destino" id="area_destino" required>
            <option value="">Selecciona un área</option>
            <?php
            if (isset($conn)) {
                $resultado = $conn->query("SELECT id_area_destino, nombre_area FROM area_destino");
                while ($row = $resultado->fetch_assoc()) {
                    echo "<option value='" . htmlspecialchars($row['id_area_destino']) . "'>" .
                         htmlspecialchars($row['nombre_area']) . "</option>";
                }
            }
            ?>
          </select>
        </div>

        <div class="form-group">
          <label for="placa_vehiculo">Placa del vehículo (opcional):</label>
          <input type="text" name="placa_vehiculo" id="placa_vehiculo" maxlength="10"
            pattern="[A-Z0-9\-]{5,10}">
        </div>

        <div class="form-group datetime-group">
          <input type="date" name="fecha" required>
          <input type="time" name="hora_entrada" required>
        </div>

        <div class="button-group">
          <button type="submit" class="button">Guardar</button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
  <script>
    $(document).ready(function () {
      $('#form-visitante').on('submit', function (e) {
        e.preventDefault();

        $.ajax({
          url: 'pase_temporalv2_visitante.php',
          type: 'POST',
          data: $(this).serialize(),
          dataType: 'json',
          success: function (response) {
            toastr.options = {
              "closeButton": true,
              "progressBar": true,
              "timeOut": "3000"
            };

            if (response.status === "success") {
              toastr.success(response.message, "Éxito");
              setTimeout(function () {
                window.location.href = "concedido_visitante.php?codigo=" + encodeURIComponent(response.codigo_qr);
              }, 3000);
            } else if (response.status === "warning") {
              toastr.warning(response.message, "Aviso");
            } else {
              toastr.error(response.message, "Error");
            }
          },
          error: function () {
            toastr.error("Error en la comunicación con el servidor.", "Error");
          }
        });
      });
    });
  </script>
</body>
</html>
