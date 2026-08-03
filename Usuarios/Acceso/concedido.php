<?php
date_default_timezone_set('America/Mexico_City');

include '../../conexion.php';

// Inicializar variables
$titulo = "ACCESO CONCEDIDO";
$tipo_registro = "entrada";
$hora_registro = "";
$hora_entrada = "";
$nombre_completo = "";
$matricula = "";

// Validar que matrícula no esté vacía
if (isset($_GET['matricula']) && !empty(trim($_GET['matricula']))) {
    $matricula = trim($_GET['matricula']);
    
    // Usar prepared statements para seguridad
    $sql_usuario = "SELECT id_usuario, nombre, apellido_paterno, apellido_materno 
                    FROM usuarios WHERE matricula_o_numero_empleado = ?";
    $stmt = $conn->prepare($sql_usuario);
    $stmt->bind_param("s", $matricula);
    $stmt->execute();
    $result_usuario = $stmt->get_result();
    
    if ($result_usuario->num_rows > 0) {
        $usuario = $result_usuario->fetch_assoc();
        $id_usuario = $usuario['id_usuario'];
        $nombre_completo = trim($usuario['nombre'] . ' ' . $usuario['apellido_paterno'] . ' ' . $usuario['apellido_materno']);
        
        // Obtener fecha y hora actual
        $hora_actual = date("H:i:s");
        $fecha_actual = date("Y-m-d");
        
        // Buscar último registro del día
        $sql_ultimo = "SELECT id_registro, hora_entrada, hora_salida 
                       FROM entradasalidas 
                       WHERE id_usuario = ? AND fecha = ? 
                       ORDER BY id_registro DESC LIMIT 1";
        
        $stmt = $conn->prepare($sql_ultimo);
        $stmt->bind_param("is", $id_usuario, $fecha_actual);
        $stmt->execute();
        $result_ultimo = $stmt->get_result();
        
        if ($result_ultimo->num_rows > 0) {
            $ultimo_registro = $result_ultimo->fetch_assoc();
            
            if ($ultimo_registro['hora_salida'] === null) {
                // Registrar SALIDA
                $sql_salida = "UPDATE entradasalidas SET hora_salida = ? WHERE id_registro = ?";
                $stmt = $conn->prepare($sql_salida);
                $stmt->bind_param("si", $hora_actual, $ultimo_registro['id_registro']);
                
                if ($stmt->execute()) {
                    $titulo = "SALIDA REGISTRADA";
                    $tipo_registro = "salida";
                    $hora_registro = $hora_actual;
                    $hora_entrada = $ultimo_registro['hora_entrada'];
                }
            } else {
                // Registrar nueva ENTRADA
                registrarEntrada($conn, $fecha_actual, $hora_actual, $id_usuario, $titulo, $tipo_registro, $hora_registro);
            }
        } else {
            // Primer registro del día - ENTRADA
            registrarEntrada($conn, $fecha_actual, $hora_actual, $id_usuario, $titulo, $tipo_registro, $hora_registro);
        }
    } else {
        $titulo = "USUARIO NO ENCONTRADO";
    }
    $stmt->close();
} else {
    $titulo = "MATRÍCULA NO VÁLIDA";
}

$conn->close();

// Función auxiliar para registrar entrada
function registrarEntrada($conn, $fecha, $hora, $id_usuario, &$titulo, &$tipo_registro, &$hora_registro) {
    $sql_entrada = "INSERT INTO entradasalidas (fecha, hora_entrada, id_usuario) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql_entrada);
    $stmt->bind_param("ssi", $fecha, $hora, $id_usuario);
    
    if ($stmt->execute()) {
        $titulo = "ACCESO CONCEDIDO";
        $tipo_registro = "entrada";
        $hora_registro = $hora;
    } else {
        $titulo = "ERROR AL REGISTRAR";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Digital Finger Access.Aceptado</title>
  <!-- Redirección automática después de 3 segundos -->
  <meta http-equiv="refresh" content="3;url=index.html">
  
  <link rel="icon" type="image/jpeg" href="../../DFA_IMG/logo.png" />
  <link rel="stylesheet" href="../../css/styles.css" />
  <link href="https://fonts.googleapis.com/css2?family=Ultra&display=swap" rel="stylesheet">

  <style>
    .acceso {
      font-size: 50px;
      font-family: 'Ultra', serif;
      color: #FFB800;
      margin: 20px 0;
      text-shadow: 2px 2px 4px black;
    }
    .contenedor-principal {
      display: flex;
      justify-content: center;
      align-items: center;
      margin-top: 50px;
    }
    .imagen-usuario {
      width: 200px;
      height: 200px;
      object-fit: contain;
      margin-right: 20px;
    }
    .form-box {
      width: 400px;
      background-color: rgba(122, 122, 122, 0.50);
      padding: 20px;
      text-align: left;
      box-shadow: 0 0 15px rgba(0,0,0,0.5);
      position: relative;
      color: black;
    }
    .form-group {
      margin-bottom: 15px;
      font-weight: bold;
    }
    .dato-texto {
      font-weight: normal;
      margin-left: 10px;
      display: inline-block;
    }
    .hora-entrada, .hora-salida { 
      color: black; 
      font-weight: bold; 
    }
  </style>
</head>
<body style="
  margin: 0;
  font-family: 'Cinzel', serif;
  background: linear-gradient(to bottom, #ffffff 0%, #ffffff 60%,rgb(255, 255, 255) 80%, #FFB800 100%);
  text-align: center;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
">

  <div class="sub-header"></div>
  <div class="header">
    <h1>Digital Finger Access </h1>
  </div>
  <div class="sub-header">
    UATX
  </div>
  <div class="main-content">
    <img src="../../DFA_IMG/escudo_uatx.png" alt="Escudo" class="logo" />
    <img src="../../DFA_IMG/logo_fcbi.png" alt="FCByT" class="fcbiyt" />
  </div>

  <!-- Título dinámico según el tipo de registro -->
  <h1 style="font-size: 50px; font-family: 'Ultra', serif; color: #FFB800; margin-top: 20px; text-shadow: 2px 2px 4px black;">
    <?php echo $titulo; ?>
  </h1>

  <div class="contenedor-principal">
    <img src="../../DFA_IMG/usuario.png" alt="Usuario" class="imagen-usuario">

    <div class="form-box">
      <div class="form-group">
        <?php
        if (isset($nombre_completo) && !empty($nombre_completo)) {
          echo "<p><strong>Usuario:</strong> " . $nombre_completo . "</p>";
          echo "<p><strong>Matrícula:</strong> " . $matricula . "</p>";
          echo "<p><strong>Fecha:</strong> " . date("d/m/Y") . "</p>";
          
          if ($tipo_registro == "entrada") {
            echo "<p class='hora-entrada'><strong>Hora de entrada:</strong> " . $hora_registro . "</p>";
          } else {
            echo "<p class='hora-entrada'><strong>Hora de entrada:</strong> " . $hora_entrada . "</p>";
            echo "<p class='hora-salida'><strong>Hora de salida:</strong> " . $hora_registro . "</p>";
          }
        } else {
          echo "<p>Error: Usuario no encontrado</p>";
        }
        ?>
      </div>
    </div>
  </div>

</body>
</html>