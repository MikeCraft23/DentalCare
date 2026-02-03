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
    
    if (isset($data->paciente_id)) { $fields[] = "paciente_id = :paciente_id"; $params[':paciente_id'] = $data->paciente_id; }
    if (isset($data->cita_id)) { $fields[] = "cita_id = :cita_id"; $params[':cita_id'] = $data->cita_id; }
    if (isset($data->monto)) { $fields[] = "monto = :monto"; $params[':monto'] = $data->monto; }
    if (isset($data->metodo_pago)) { $fields[] = "metodo_pago = :metodo_pago"; $params[':metodo_pago'] = $data->metodo_pago; }
    if (isset($data->estado)) { $fields[] = "estado = :estado"; $params[':estado'] = $data->estado; }
    
    if (empty($fields)) {
        echo json_encode(['success' => false, 'error' => 'No hay campos para actualizar']);
        exit;
    }
    
    $sql = "UPDATE pagos SET " . implode(', ', $fields) . " WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    
    echo json_encode(['success' => true, 'message' => 'Pago actualizado']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
