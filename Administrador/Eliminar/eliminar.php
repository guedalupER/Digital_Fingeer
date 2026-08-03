<?php
include '../../conexion.php';

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['eliminar']) && isset($_POST['matricula_eliminar'])) {
    $matriculaEliminar = $conn->real_escape_string($_POST['matricula_eliminar']);

    // 1. Obtener id_usuario a partir de la matrícula
    $sqlObtenerId = "SELECT id_usuario FROM usuarios WHERE matricula_o_numero_empleado = '$matriculaEliminar'";
    $resultado = $conn->query($sqlObtenerId);

    if ($resultado && $resultado->num_rows > 0) {
        $fila = $resultado->fetch_assoc();
        $idUsuario = $fila['id_usuario'];

        // 2. Eliminar primero de huellasdactilares (relación con id_usuario)
        $conn->query("DELETE FROM huellasdactilares WHERE id_usuario = $idUsuario");

        // 3. Eliminar de vehiculos (relación con id_usuario)
        $conn->query("DELETE FROM vehiculos WHERE id_usuario = $idUsuario");

        // 4. Finalmente, eliminar de usuarios
        $sqlEliminarUsuario = "DELETE FROM usuarios WHERE id_usuario = $idUsuario";
        if ($conn->query($sqlEliminarUsuario)) {
            $mensaje = "Usuario con matrícula $matriculaEliminar eliminado correctamente.";
            header("Location: ../menu.html?tipo=success&mensaje=" . urlencode($mensaje));
            exit();
        } else {
            $mensaje = "Error al eliminar el usuario: " . $conn->error;
            header("Location: ../menu.html?tipo=error&mensaje=" . urlencode($mensaje));
            exit();
        }
    } else {
        $mensaje = "No se encontró un usuario con la matrícula: $matriculaEliminar";
        header("Location: ../menu.html?tipo=error&mensaje=" . urlencode($mensaje));
        exit();
    }
}
?>
