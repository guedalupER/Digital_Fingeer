<?php
include '../../conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_visitante = $_POST['id_visitante'];
    $nombre = $_POST['nombre'];
    $apellido_paterno = $_POST['apellido_paterno'];
    $apellido_materno = $_POST['apellido_materno'];

    $sql = "UPDATE visitantes SET 
            nombre = ?, 
            apellido_paterno = ?, 
            apellido_materno = ?
            WHERE id_visitante = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $nombre, $apellido_paterno, $apellido_materno, $id_visitante);

    if ($stmt->execute()) {
         header( "Location: ../menu.html?tipo=success&mensaje=Datos actualizados correctamente.");
    } else {
         header( "Location: ../menu.html?tipo=success&mensaje= Error al actualizar: " . $stmt->error);
    }

    $stmt->close();
    $conn->close();
}
?>
