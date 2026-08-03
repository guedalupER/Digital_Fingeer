<?php
$conexion = new mysqli("localhost", "root", "", "control_accesosv5");

if ($conexion->connect_error) {
    die("ERROR: Conexión fallida: " . $conexion->connect_error);
}

$tipo = $_POST['tipo_reporte'];
$fechaInicio = $_POST['fecha_inicio'];
$fechaFin = $_POST['fecha_fin'];

if (!$fechaInicio || !$fechaFin) {
    echo "ERROR: Debes ingresar ambas fechas.";
    exit;
}

if ($fechaFin < $fechaInicio) {
    echo "ERROR: La fecha final no puede ser menor que la inicial.";
    exit;
}

if ($tipo === 'individual') {
    $usuarioInput = $conexion->real_escape_string(trim($_POST['usuario']));

    if ($usuarioInput === '') {
        echo "ERROR: Debes ingresar un nombre o matrícula.";
        exit;
    }

    $query = "SELECT id_usuario 
              FROM usuarios 
              WHERE matricula_o_numero_empleado = '$usuarioInput'
              OR CONCAT(nombre, ' ', apellido_paterno, ' ', apellido_materno) LIKE '%$usuarioInput%'";

    $res = $conexion->query($query);

    if (!$res || $res->num_rows === 0) {
        echo "ERROR: No se encontró el usuario con ese nombre o matrícula.";
        exit;
    }

    $fila = $res->fetch_assoc();
    $id_usuario = $fila['id_usuario'];

    $consulta = "SELECT e.*, u.nombre, u.apellido_paterno, u.apellido_materno, u.rol
                 FROM entradasalidas e
                 JOIN usuarios u ON e.id_usuario = u.id_usuario
                 WHERE e.id_usuario = $id_usuario
                 AND e.fecha BETWEEN '$fechaInicio' AND '$fechaFin'";
} else {
    $consulta = "SELECT e.*, u.nombre, u.apellido_paterno, u.apellido_materno, u.rol
                 FROM entradasalidas e
                 LEFT JOIN usuarios u ON e.id_usuario = u.id_usuario
                 WHERE e.fecha BETWEEN '$fechaInicio' AND '$fechaFin'";
}

$resultado = $conexion->query($consulta);

if (!$resultado || $resultado->num_rows === 0) {
    echo "SIN_RESULTADOS";
    exit;
}

// Si hay resultados:
ob_start(); // Capturar el HTML generado
?>

<div class='reporte-container'>
    <style>
        title {
  font-size: 36px;
  color:#8B0000;
  margin: 0;
}
  table {
    width: 100%;
    border-collapse: collapse;
    font-family: Arial, sans-serif;
  }

  th {
    background-color: #4B0000;
    color: white;
    padding: 10px;
    border: 1px solid #ccc;
    text-align: left;
  }

  td {
    padding: 10px;
    border: 1px solid #ccc;
  }

  tr:nth-child(even) {
    background-color: #f2f2f2;
  }

  tr:hover {
    background-color:rgb(158, 158, 158);
  }

  @media print {
    th {
      background-color: #8B0000 !important;
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
    }
    tr:nth-child(even) {
      background-color: #f2f2f2 !important;
    }
  }
</style>

    <div class='reporte-header'>
 <div class='reporte-titulos'>
            <h1>Digital Finger Access V</h1>
            <h2>Reporte de Accesos FCBIyT</h2>
        </div>
    </div>

    <table>
        <tr>
            <th>ID Registro</th>
            <th>ID Usuario</th>
            <th>Nombre Completo</th>
            <th>Rol</th>
            <th>ID Visitante</th>
            <th>Fecha</th>
            <th>Hora Entrada</th>
            <th>Hora Salida</th>
        </tr>

<?php
while ($fila = $resultado->fetch_assoc()) {
    $nombreCompleto = isset($fila['nombre']) 
        ? $fila['nombre'] . " " . $fila['apellido_paterno'] . " " . $fila['apellido_materno']
        : "No registrado";
    $rol = isset($fila['rol']) ? ucfirst($fila['rol']) : "Visitante";

    echo "<tr>
            <td>{$fila['id_registro']}</td>
            <td>{$fila['id_usuario']}</td>
            <td>{$nombreCompleto}</td>
            <td>{$rol}</td>
            <td>{$fila['id_visitante']}</td>
            <td>{$fila['fecha']}</td>
            <td>{$fila['hora_entrada']}</td>
            <td>{$fila['hora_salida']}</td>
          </tr>";
}
?>

    </table>
</div>

<?php
$conexion->close();
echo ob_get_clean();
?>
