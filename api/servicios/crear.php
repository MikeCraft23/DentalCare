<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once '../config/database.php';

$conn = getConnection();

if (!$conn) {
    echo json_encode(['success' => false, 'error' => 'Error de conexión']);
    exit;
}

$data = json_decode(file_get_contents("php://input"));

if (empty($data->nombre) || empty($data->precio)) {
    echo json_encode(['success' => false, 'error' => 'Nombre y precio son requeridos']);
    exit;
}

try {
    $sql = "INSERT INTO servicios (nombre, descripcion, precio, duracion_minutos, activo) 
            VALUES (:nombre, :descripcion, :precio, :duracion, :activo)";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':nombre' => $data->nombre,
        ':descripcion' => $data->descripcion ?? '',
        ':precio' => $data->precio,
        ':duracion' => $data->duracion_minutos ?? 30,
        ':activo' => $data->activo ?? 1
    ]);
    
    echo json_encode(['success' => true, 'message' => 'Servicio creado', 'id' => $conn->lastInsertId()]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
