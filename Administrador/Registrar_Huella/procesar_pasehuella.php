<?php
// Conexión a la base de datos
include '../../conexion.php';

$mensaje = "";
$tipo = "error"; // Asumimos error por defecto

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['usuario'])) {
    $id_usuario = $_POST['usuario'];
    $matricula = "";

    // Obtener la matrícula correcta desde la columna "matricula_o_numero_empleado"
    $sql = "SELECT matricula_o_numero_empleado FROM usuarios WHERE id_usuario = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Error al preparar la consulta: " . $conn->error);
    }

    $stmt->bind_param("i", $id_usuario);
    $stmt->execute();
    $stmt->bind_result($matricula);
    $stmt->fetch();
    $stmt->close();

    if (isset($_FILES["imagen_huella"]) && $_FILES["imagen_huella"]["error"] == 0) {
        $archivoTmp = $_FILES["imagen_huella"]["tmp_name"];
        $nombreArchivo = basename($_FILES["imagen_huella"]["name"]);
        $extension = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));
        $nombreSinExtension = pathinfo($nombreArchivo, PATHINFO_FILENAME);

        // Verificar que sea PNG y que el nombre del archivo sea "huella"
        if ($extension === "png" && strtolower($nombreSinExtension) === "huella") {
            // Ruta específica para guardar las huellas
            $rutaDestino = "C:/xampp/htdocs/DFA_4/DFA_Huellas generadas/huella_" . $matricula . ".png";
            
            // Crear directorio si no existe
            $directorio = dirname($rutaDestino);
            if (!is_dir($directorio)) {
                if (!mkdir($directorio, 0777, true)) {
                    $mensaje = "Error: No se pudo crear el directorio para guardar las huellas.";
                    $tipo = "error";
                    header("Location: error.html?tipo=$tipo&mensaje=" . urlencode($mensaje));
                    exit;
                }
            }

            if (move_uploaded_file($archivoTmp, $rutaDestino)) {
                // Simular datos biométricos
                $minucias = bin2hex(random_bytes(16));
                $distancia_minucias = round(mt_rand(50, 150) / 100, 3);
                $orientacion = mt_rand(0, 360);
                $plantilla = bin2hex(random_bytes(16));

                $stmt = $conn->prepare("INSERT INTO huellasdactilares (minucias, distancia_minucias, orientacion, plantilla_biometrica, id_usuario) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sddsi", $minucias, $distancia_minucias, $orientacion, $plantilla, $id_usuario);

                if ($stmt->execute()) {
                    $mensaje = "Huella registrada correctamente. Imagen guardada en: " . $rutaDestino;
                    $tipo = "success";
                } else {
                    $mensaje = "Error al guardar en la base de datos: " . $stmt->error;
                    $tipo = "error";
                }

                $stmt->close();
            } else {
                $mensaje = "No se pudo guardar la imagen en el servidor. Verifica los permisos del directorio.";
                $tipo = "error";
            }
        } else {
            $mensaje = "La imagen debe llamarse exactamente 'huella.png'.";
            $tipo = "error";
        }
    } else {
        $mensaje = "Debes seleccionar una imagen válida.";
        $tipo = "error";
    }
}

$conn->close();

// Redirigir dependiendo del resultado
if ($tipo === "success") {
    header("Location: ../menu.html?tipo=$tipo&mensaje=" . urlencode($mensaje));
} else {
    header("Location: error.html?tipo=$tipo&mensaje=" . urlencode($mensaje));
}
exit;
?>