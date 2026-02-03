<?php
session_start();
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once '../config/database.php';

$conn = getConnection();
if (!$conn) {
    http_response_code(500);
    echo json_encode(["success" => false, "error" => "Error de conexión"]);
    exit;
}

$paciente_id = isset($_GET['paciente_id']) ? $_GET['paciente_id'] : null;

if (!$paciente_id) {
    http_response_code(400);
    echo json_encode(["success" => false, "error" => "ID de paciente requerido"]);
    exit;
}

try {
    $query = "SELECT COUNT(*) as count FROM notificaciones WHERE paciente_id = :paciente_id AND leida = FALSE";
    $stmt = $conn->prepare($query);
    $stmt->execute([':paciente_id' => $paciente_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo json_encode(["success" => true, "count" => (int)$result['count']]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}
?>
