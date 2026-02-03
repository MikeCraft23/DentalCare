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

if (empty($data->factura_id)) {
    http_response_code(400);
    echo json_encode(["success" => false, "error" => "ID de factura requerido"]);
    exit;
}

try {
    // Obtener datos de la factura
    $query = "SELECT f.*, p.nombre as paciente_nombre, p.id as paciente_id
              FROM facturas f
              JOIN pacientes p ON f.paciente_id = p.id
              WHERE f.id = :id";
    $stmt = $conn->prepare($query);
    $stmt->execute([':id' => $data->factura_id]);
    $factura = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$factura) {
        throw new Exception("Factura no encontrada");
    }
    
    // Crear notificación para el paciente
    $titulo = "Nueva Factura: " . $factura['numero_factura'];
    $mensaje = "Se ha generado una nueva factura por un total de $" . number_format($factura['total'], 2) . ". Puede ver los detalles en la sección de Mis Facturas.";
    
    $query = "INSERT INTO notificaciones (paciente_id, tipo, titulo, mensaje, factura_id) 
              VALUES (:paciente_id, 'factura', :titulo, :mensaje, :factura_id)";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([
        ':paciente_id' => $factura['paciente_id'],
        ':titulo' => $titulo,
        ':mensaje' => $mensaje,
        ':factura_id' => $factura['id']
    ]);
    
    echo json_encode([
        "success" => true, 
        "message" => "Notificación enviada a " . $factura['paciente_nombre']
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}
?>
