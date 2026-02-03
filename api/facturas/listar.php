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

try {
    $query = "SELECT f.*, p.nombre as paciente_nombre, p.email as paciente_email,
              c.fecha as cita_fecha
              FROM facturas f
              JOIN pacientes p ON f.paciente_id = p.id
              JOIN citas c ON f.cita_id = c.id
              ORDER BY f.created_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $facturas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(["success" => true, "data" => $facturas]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}
?>
