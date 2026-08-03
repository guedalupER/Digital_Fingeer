<?php
include '.../../conexion.php';
$titulo_admin = "Buscar Usuario";
include 'includes/encabezado.php';

$usuarios = []; // array para almacenar los resultados
$mensaje = "";

// Lógica de búsqueda
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['busqueda'])) {
    $busqueda = $conexion->real_escape_string($_POST['busqueda']);
    
    $sql = "SELECT * FROM usuarios 
            WHERE matricula_o_numero_empleado LIKE '%$busqueda%'
            OR apellido_paterno LIKE '%$busqueda%'
            OR apellido_materno LIKE '%$busqueda%'
            OR nombre LIKE '%$busqueda%'
            ORDER BY apellido_paterno ASC, apellido_materno ASC, nombre ASC";

    $result = $conexion->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $usuarios[] = $row;
        }
    } else {
        $mensaje = urlencode("No se encontró ningún usuario que coincida con la búsqueda.");
        $tipo="error";
    }
}

// Redirige al menú principal con los parámetros tipo (success/error) y mensaje (texto)
header("Location: ../menu.html?mensaje=$mensaje&tipo=$tipo");
exit;
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Buscar Usuario</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="contenedor">
  <h2>Buscar Usuario</h2>

  <form method="POST" action="buscar_usuario.php">
    <input type="text" name="busqueda" placeholder="Ingrese matrícula, número de empleado, apellido o nombre" required>
    <button type="submit">Buscar</button>
  </form>

  <?php if ($mensaje): ?>
    <p style="color:red;"><?php echo htmlspecialchars($mensaje); ?></p>
  <?php endif; ?>

  <?php if (!empty($usuarios)): ?>
    <table>
      <thead>
        <tr>
          <th>Nombre</th>
          <th>Apellido Paterno</th>
          <th>Apellido Materno</th>
          <th>Correo</th>
          <th>Teléfono</th>
          <th>Matrícula / No. Empleado</th>
          <th>Acción</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($usuarios as $usuario): ?>
        <tr>
          <td><?php echo htmlspecialchars($usuario['nombre']); ?></td>
          <td><?php echo htmlspecialchars($usuario['apellido_paterno']); ?></td>
          <td><?php echo htmlspecialchars($usuario['apellido_materno']); ?></td>
          <td><?php echo htmlspecialchars($usuario['correo_electronico']); ?></td>
          <td><?php echo htmlspecialchars($usuario['telefono']); ?></td>
          <td><?php echo htmlspecialchars($usuario['matricula_o_numero_empleado']); ?></td>
          <td>
          <div style="display: flex; gap: 10px;">
              <form method="POST" action="eliminar_usuario.php" style="margin:0;">
              <input type="hidden" name="matricula" value="<?php echo htmlspecialchars($usuario['matricula_o_numero_empleado']); ?>">
              <button type="submit" class="btn-rojo">Eliminar</button>
              </form>
              <form method="POST" action="modificar_usuario.php" style="margin:0;">
              <input type="hidden" name="matricula" value="<?php echo htmlspecialchars($usuario['matricula_o_numero_empleado']); ?>">
              <button type="submit" class="btn-azul">Modificar</button>
              </form>
          </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

</body>
</html>
