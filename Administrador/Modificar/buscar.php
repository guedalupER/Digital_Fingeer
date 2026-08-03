<?php 
include '../../conexion.php';

$criterio = $_GET['criterio'] ?? '';

// Si el criterio está vacío, no devolver resultados
if (empty(trim($criterio))) {
    echo json_encode(['success' => false, 'message' => 'Por favor, ingresa un término de búsqueda.']);
    exit;
}

$like = "%$criterio%";

$sql = "SELECT u.id_usuario, u.matricula_o_numero_empleado, u.nombre, u.apellido_paterno, 
               u.apellido_materno, u.telefono, u.correo_electronico, ad.nombre_carrera
        FROM usuarios u
        INNER JOIN adscripcion ad ON u.id_adscripcion = ad.id
        WHERE u.nombre LIKE ? 
           OR u.apellido_paterno LIKE ? 
           OR u.apellido_materno LIKE ? 
           OR u.matricula_o_numero_empleado LIKE ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $like, $like, $like, $like);
$stmt->execute();
$result = $stmt->get_result();

$usuarios = [];

while ($row = $result->fetch_assoc()) {
    $usuarios[] = $row;
}

$stmt->close();
$conn->close();

if (count($usuarios) > 0) {
    echo json_encode(['success' => true, 'data' => $usuarios]);
} else {
    echo json_encode(['success' => false, 'message' => 'No se encontraron resultados para: "' . htmlspecialchars($criterio) . '"']);
}
?>