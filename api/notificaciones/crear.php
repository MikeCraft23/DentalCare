<?php
session_start();
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once '../config/database.php';

$conn = getConnection();
if (!$conn) {
    http_response_code(500);
    echo json_encode(["success" => false, "error" => "Error de conexión"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"));

if (empty($data->paciente_id) || empty($data->titulo)) {
    http_response_code(400);
    echo json_encode(["success" => false, "error" => "Paciente y título son requeridos"]);
    exit;
}

try {
    $query = "INSERT INTO notificaciones (paciente_id, tipo, titulo, mensaje, factura_id) 
              VALUES (:paciente_id, :tipo, :titulo, :mensaje, :factura_id)";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([
        ':paciente_id' => $data->paciente_id,
        ':tipo' => $data->tipo ?? 'general',
        ':titulo' => $data->titulo,
        ':mensaje' => $data->mensaje ?? '',
        ':factura_id' => $data->factura_id ?? null
    ]);
    
    echo json_encode([
        "success" => true,
        "message" => "Notificación creada",
        "id" => $conn->lastInsertId()
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}
?>
