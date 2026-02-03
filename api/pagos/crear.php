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
    echo json_encode(['success' => false, 'error' => 'Error de conexión a la base de datos']);
    exit;
}

$data = json_decode(file_get_contents("php://input"));

if (empty($data->paciente_id) || empty($data->monto)) {
    echo json_encode(['success' => false, 'error' => 'Paciente y monto son requeridos']);
    exit;
}

try {
    $sql = "INSERT INTO pagos (paciente_id, cita_id, monto, metodo_pago, estado) 
            VALUES (:paciente_id, :cita_id, :monto, :metodo_pago, :estado)";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':paciente_id' => $data->paciente_id,
        ':cita_id' => $data->cita_id ?? null,
        ':monto' => $data->monto,
        ':metodo_pago' => $data->metodo_pago ?? 'efectivo',
        ':estado' => $data->estado ?? 'pendiente'
    ]);
    
    echo json_encode(['success' => true, 'message' => 'Pago registrado', 'id' => $conn->lastInsertId()]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
