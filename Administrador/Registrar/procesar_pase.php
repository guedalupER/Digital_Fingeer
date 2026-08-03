 <?php
// Incluye el archivo de conexión a la base de datos
include  '../../conexion.php';

// Detecta la página desde la cual se envió el formulario para asignar automáticamente el rol
$referer = $_SERVER['HTTP_REFERER'] ?? '';
$rol = 'alumno'; // Valor por defecto

// Detectar el rol según el nombre del formulario que envió la solicitud
if (strpos($referer, 'registro_trabajador.php') !== false) {
    $rol = 'maestro';
} elseif (strpos($referer, 'registro_administrador.php') !== false) {
    $rol = 'personal_administrativo';
} elseif (strpos($referer, 'registro_estudiante.php') !== false) {
    $rol = 'alumno';
}

// Verifica que se hayan recibido todos los campos requeridos desde el formulario
if (
    isset($_POST['nombre'], $_POST['Matricula'], $_POST['apellido_paterno'], $_POST['apellido_materno'], 
          $_POST['adscripcion'], $_POST['telefono'], $_POST['correo'])
) {
    // Sanitiza y almacena las variables del formulario
    $nombre = trim($_POST['nombre']);
    $matricula = trim($_POST['Matricula']);
    $apellido_paterno = trim($_POST['apellido_paterno']);
    $apellido_materno = trim($_POST['apellido_materno']);
    $adscripcion = intval($_POST['adscripcion']);
    $telefono = trim($_POST['telefono']);
    $correo = trim($_POST['correo']);

    // Lista de roles permitidos según el diseño de la base de datos
    $roles_permitidos = ['alumno', 'maestro', 'personal_administrativo'];

    // Si el rol detectado no es válido, redirige con error
    if (!in_array($rol, $roles_permitidos)) {
        $mensaje = urlencode("Rol inválido detectado automáticamente.");
        $tipo = "error";
        header("Location: ../menu2.php?mensaje=$mensaje&tipo=$tipo");
        exit;
    }

    // Verifica si ya existe un usuario con la misma matrícula o correo
    $verificar = $conn->prepare("SELECT * FROM usuarios WHERE matricula_o_numero_empleado = ? OR correo_electronico = ?");
    $verificar->bind_param("ss", $matricula, $correo);
    $verificar->execute();
    $resultado = $verificar->get_result();

    // Si ya existe el usuario, muestra mensaje de error
    if ($resultado->num_rows > 0) {
        $mensaje = urlencode("La matrícula o el correo ya existen.");
        $tipo = "error";
    } else {
        // Prepara la sentencia para insertar un nuevo usuario
        $stmt = $conn->prepare("INSERT INTO usuarios 
            (matricula_o_numero_empleado, nombre, apellido_paterno, apellido_materno, telefono, correo_electronico, rol, id_adscripcion) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        
        // Asocia los parámetros
        $stmt->bind_param("sssssssi", $matricula, $nombre, $apellido_paterno, $apellido_materno, $telefono, $correo, $rol, $adscripcion);

        // Ejecuta la inserción
        if ($stmt->execute()) {
            // Mensaje de éxito si la inserción fue correcta
            $mensaje = urlencode("Registro exitoso como $rol.");
            $tipo = "success";
        } else {
            // Mensaje de error si la ejecución falla
            $mensaje = urlencode("Error al guardar: " . $stmt->error);
            $tipo = "error";
        }

        // Cierra la sentencia preparada
        $stmt->close();
    }

    // Cierra la verificación y la conexión
    $verificar->close();
    $conn->close();

} else {
    // Si faltan campos requeridos, muestra mensaje de error
    $mensaje = urlencode("Faltan campos obligatorios.");
    $tipo = "error";
}

// Redirige al menú principal con los parámetros tipo (success/error) y mensaje (texto)
header("Location: ../menu.html?mensaje=$mensaje&tipo=$tipo");
exit;
?>