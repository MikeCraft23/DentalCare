<?php
session_start();
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");
header("Access-Control-Allow-Headers: Content-Type");

require_once '../config/database.php';

$conn = getConnection();
if (!$conn) {
    http_response_code(500);
    echo json_encode(["success" => false, "error" => "Error de conexión"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"));

if (empty($data->id)) {
    http_response_code(400);
    echo json_encode(["success" => false, "error" => "ID requerido"]);
    exit;
}

try {
    $query = "UPDATE notificaciones SET leida = TRUE WHERE id = :id";
    $stmt = $conn->prepare($query);
    $stmt->execute([':id' => $data->id]);
    
    echo json_encode(["success" => true, "message" => "Notificación marcada como leída"]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}
?>
