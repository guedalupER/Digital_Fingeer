<?php
include '../../conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matricula = $_POST['matricula'];
    $placa = $_POST['placa'];
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];

    // Buscar ID del usuario por matrícula
    $sql_usuario = "SELECT id_usuario FROM usuarios WHERE matricula_o_numero_empleado = ?";
    $stmt_usuario = $conn->prepare($sql_usuario);
    $stmt_usuario->bind_param("s", $matricula);
    $stmt_usuario->execute();
    $stmt_usuario->bind_result($id_usuario);

    if ($stmt_usuario->fetch()) {
        $stmt_usuario->close();

        // Insertar vehículo
        $sql_vehiculo = "INSERT INTO vehiculos (placa, marca, modelo, id_usuario) VALUES (?, ?, ?, ?)";
        $stmt_vehiculo = $conn->prepare($sql_vehiculo);
        $stmt_vehiculo->bind_param("sssi", $placa, $marca, $modelo, $id_usuario);

        if ($stmt_vehiculo->execute()) {
            // Éxito
            $mensaje = urlencode("Vehículo registrado correctamente.");
            $tipo = "success";
            header("Location: ../menu.html?mensaje=$mensaje&tipo=$tipo");
        } else {
            // Error al registrar
            $mensaje = urlencode("Error al registrar vehículo: " . $stmt_vehiculo->error);
            $tipo = "error";
            header("Location: ../menu.html?mensaje=$mensaje&tipo=$tipo");
        }

        $stmt_vehiculo->close();
    } else {
        // No se encontró el usuario
        $mensaje = urlencode("No se encontró un usuario con esa matrícula.");
        $tipo = "error";
    header("Location: ../menu.html?mensaje=$mensaje&tipo=$tipo");
        }

    $conn->close();
    exit();
}
?>
