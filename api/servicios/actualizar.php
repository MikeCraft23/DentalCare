<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: PUT, OPTIONS');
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

if (empty($data->id)) {
    echo json_encode(['success' => false, 'error' => 'ID requerido']);
    exit;
}

try {
    $fields = [];
    $params = [':id' => $data->id];
    
    if (isset($data->nombre)) { $fields[] = "nombre = :nombre"; $params[':nombre'] = $data->nombre; }
    if (isset($data->descripcion)) { $fields[] = "descripcion = :descripcion"; $params[':descripcion'] = $data->descripcion; }
    if (isset($data->precio)) { $fields[] = "precio = :precio"; $params[':precio'] = $data->precio; }
    if (isset($data->duracion_minutos)) { $fields[] = "duracion_minutos = :duracion"; $params[':duracion'] = $data->duracion_minutos; }
    if (isset($data->activo)) { $fields[] = "activo = :activo"; $params[':activo'] = $data->activo; }
    
    if (empty($fields)) {
        echo json_encode(['success' => false, 'error' => 'No hay campos para actualizar']);
        exit;
    }
    
    $sql = "UPDATE servicios SET " . implode(', ', $fields) . " WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    
    echo json_encode(['success' => true, 'message' => 'Servicio actualizado']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
