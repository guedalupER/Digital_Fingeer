<?php
include '../../conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_usuario = $_POST['id_usuario'];
    $nombre = $_POST['nombre'];
    $apellido_paterno = $_POST['apellido_paterno'];
    $apellido_materno = $_POST['apellido_materno'];
    $telefono = $_POST['telefono'];
    $correo_electronico = $_POST['correo_electronico'];

    $sql = "UPDATE usuarios SET 
                nombre = ?, 
                apellido_paterno = ?, 
                apellido_materno = ?, 
                telefono = ?, 
                correo_electronico = ?
            WHERE id_usuario = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", $nombre, $apellido_paterno, $apellido_materno, $telefono, $correo_electronico, $id_usuario);

    if ($stmt->execute()) {
         header( "Location: ../menu.html?tipo=success&mensaje=Datos actualizados correctamente.");
    } else {
         header( "Location: editar_usuario_general.html?tipo=&mensajeError al actualizar: " . $stmt->error);
    }

    $stmt->close();
    $conn->close();
}
?>
