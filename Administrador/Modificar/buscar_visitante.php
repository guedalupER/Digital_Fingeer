<?php
include '../../conexion.php';

$criterio = $_GET['criterio'] ?? '';

// Validar que el criterio no esté vacío
if (empty(trim($criterio))) {
    echo json_encode(['success' => false, 'message' => 'Por favor, ingresa un término de búsqueda.']);
    exit;
}

$like = "%$criterio%";

$sql = "SELECT v.id_visitante, v.nombre, v.apellido_paterno, v.apellido_materno, e.hora_entrada, e.hora_salida
        FROM visitantes v
        INNER JOIN entradasalidas e ON v.id_visitante = e.id_visitante
        WHERE v.nombre LIKE ? 
           OR v.apellido_paterno LIKE ? 
           OR v.apellido_materno LIKE ? 
           OR e.hora_entrada LIKE ? 
           OR e.hora_salida LIKE ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss", $like, $like, $like, $like, $like);
$stmt->execute();
$result = $stmt->get_result();

$visitantes = [];

while ($row = $result->fetch_assoc()) {
    $visitantes[] = $row;
}

$stmt->close();
$conn->close();

if (count($visitantes) > 0) {
    echo json_encode(['success' => true, 'data' => $visitantes]);
} else {
    echo json_encode(['success' => false, 'message' => 'No se encontraron resultados para: "' . htmlspecialchars($criterio) . '"']);
}
?>