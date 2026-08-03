<?php
include '../../conexion.php';
if (isset($_POST['nombre'])) {
    $nombre_completo = trim($_POST['nombre']);

    // Preparar la consulta
    $sql = "SELECT * FROM usuarios WHERE CONCAT(nombre, ' ', apellido_paterno, ' ', apellido_materno) = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("s", $nombre_completo);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            $fila = $resultado->fetch_assoc();
            $id_usuario = $fila['id_usuario'];

            // Insertar hora de entrada y motivo en la tabla entradasalidas
            $insert = "INSERT INTO entradasalidas (id_usuario, hora_entrada) VALUES ( ?, NOW())";
            $stmt_insert = $conn->prepare($insert);

            if ($stmt_insert) {
                $stmt_insert->bind_param("i", $id_usuario);
                $stmt_insert->execute();
                $mensaje=urlencode("Acceso confirmado. Se registró la hora de entrada correctamente.");
                $tipo="success";
                $stmt_insert->close();
            } else {
                $mensaje= urlencode("Error al registrar hora de entrada: " . $conn->error);
                $tipo="error";
            }

        } else {
            $mensaje= urlencode( "El nombre '$nombre_completo' no está registrado.");
            $tipo="error";
        }   

        $stmt->close();
    } else {
        $mensaje= urlencode( "Error en la consulta: " . $conn->error);
        $tipo= "error";
    }

    $conn->close();
} else {
    $mensaje= urlencode("Faltan datos del formulario.");
    $tipo="error";
}

// Redirige al menú principal con los parámetros tipo (success/error) y mensaje (texto)
header("Location: ../menu.html?mensaje=$mensaje&tipo=$tipo");
exit;
?>
