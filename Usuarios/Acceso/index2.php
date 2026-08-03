<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Digital Finger Access Version1.</title>
  <link rel="icon" type="image/jpeg" href="../../DFA_IMG/th.logo.png" />
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../css/styles.css" />
  
  <style>
    .scan-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 15px;
      margin: 20px 0;
    }
    .scan-container select, 
    .scan-container input, 
    .scan-container button {
      padding: 10px;
      font-size: 16px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }
    .scan-container button {
      background-color: #4B0000;
      color: white;
      border: none;
      cursor: pointer;
      padding: 10px 20px;
    }
    .scan-container button:hover {
      background-color: #8B0000;
    }
    .info-text {
      font-size: 14px;
      color: #666;
      margin-top: 10px;
    }
  </style>
</head>

<body>
  <div class="sub-header"></div>
  <div class="header">
    <h1>Digital Finger Access V1</h1>
  </div>
  <div class="sub-header">UATX</div>

  <div class="main-content">
    <img src="../../DFA_IMG/escudo_uatx.png" alt="Escudo" class="logo" />
    <img src="../../DFA_IMG/escudo2.png" alt="FCByT" class="fcbiyt" />
    <br><br> 

    <h2>Simulación de Escaneo de Huella/QR (usuarios)</h2>

    <div class="scan-container">
      <select name="matricula" id="matricula" required>
        <option value="">Selecciona tu matrícula</option>
        <?php
        include '../../conexion.php';
        $sql = "SELECT matricula_o_numero_empleado AS matricula FROM usuarios";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<option value='" . $row['matricula'] . "'>" . $row['matricula'] . "</option>";
            }
        } else {
            echo "<option value=''>No hay matrículas disponibles</option>";
        }
        $conn->close();
        ?>
      </select>

      <input type="file" id="huellaInput" accept="image/png">
      <button onclick="escanear()">Escanear Huella</button>
      
      <p class="info-text">Selecciona tu matrícula y sube tu huella (huella_[matricula].png)</p>
    </div>

    <div class="mensaje" id="mensaje"></div>
  </div>

  <img src="../../DFA_IMG/garza1.png" alt="Garza" class="garza1" />

  <script>
    function escanear() {
      var matricula = document.getElementById('matricula').value;
      var huellaInput = document.getElementById('huellaInput').files;

      if (matricula === "") {
        alert("Por favor, seleccione una matrícula.");
        return;
      }

      if (huellaInput.length > 0) {
        var huellaFile = huellaInput[0];
        var fileName = huellaFile.name;
        var fileExtension = fileName.split('.').pop().toLowerCase();
        var fileBaseName = fileName.substring(0, fileName.lastIndexOf('.'));

        // Validar que el nombre sea exactamente huella_[matricula]
        var expectedFileName = 'huella_' + matricula;

        if (fileExtension === "png" && fileBaseName === expectedFileName) {
          window.location.href = 'concedido.php?matricula=' + encodeURIComponent(matricula);
        } else {
          document.getElementById('mensaje').innerHTML = "Nombre o formato inválido. El archivo debe llamarse exactamente: 'huella_" + matricula + ".png'";
          window.location.href = 'denegado.html';
        }
      } else {
        document.getElementById('mensaje').innerHTML = "Por favor, suba una huella llamada 'huella_" + matricula + ".png' en formato .png.";
        window.location.href = 'error.html';
      }
    }
  </script>
</body>
</html>