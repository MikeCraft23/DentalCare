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
    echo json_encode(["success" => false, "error" => "Error de conexión a la base de datos"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"));

if (empty($data->cita_id) || empty($data->paciente_id)) {
    http_response_code(400);
    echo json_encode(["success" => false, "error" => "Datos incompletos"]);
    exit;
}

try {
    $conn->beginTransaction();
    
    // Generar número de factura único
    $year = date('Y');
    $query = "SELECT COUNT(*) as count FROM facturas WHERE YEAR(fecha_emision) = :year";
    $stmt = $conn->prepare($query);
    $stmt->execute([':year' => $year]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $numero = str_pad($result['count'] + 1, 5, '0', STR_PAD_LEFT);
    $numero_factura = "FAC-{$year}-{$numero}";
    
    // Obtener información del servicio de la cita
    $query = "SELECT c.*, s.nombre as servicio_nombre, s.precio as servicio_precio, s.id as servicio_id,
              p.nombre as paciente_nombre, p.email as paciente_email, p.telefono as paciente_telefono
              FROM citas c 
              JOIN servicios s ON c.servicio_id = s.id 
              JOIN pacientes p ON c.paciente_id = p.id
              WHERE c.id = :cita_id";
    $stmt = $conn->prepare($query);
    $stmt->execute([':cita_id' => $data->cita_id]);
    $cita = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$cita) {
        throw new Exception("Cita no encontrada");
    }
    
    $subtotal = $cita['servicio_precio'];
    $impuesto = $subtotal * 0.16; // 16% IVA
    $total = $subtotal + $impuesto;
    
    // Crear factura
    $query = "INSERT INTO facturas (numero_factura, cita_id, paciente_id, subtotal, impuesto, total) 
              VALUES (:numero_factura, :cita_id, :paciente_id, :subtotal, :impuesto, :total)";
    $stmt = $conn->prepare($query);
    $stmt->execute([
        ':numero_factura' => $numero_factura,
        ':cita_id' => $data->cita_id,
        ':paciente_id' => $data->paciente_id,
        ':subtotal' => $subtotal,
        ':impuesto' => $impuesto,
        ':total' => $total
    ]);
    
    $factura_id = $conn->lastInsertId();
    
    $query = "INSERT INTO factura_detalle (factura_id, servicio_id, cantidad, precio_unitario, subtotal) 
              VALUES (:factura_id, :servicio_id, 1, :precio_unitario, :subtotal)";
    $stmt = $conn->prepare($query);
    $stmt->execute([
        ':factura_id' => $factura_id,
        ':servicio_id' => $cita['servicio_id'],
        ':precio_unitario' => $cita['servicio_precio'],
        ':subtotal' => $cita['servicio_precio']
    ]);
    
    $conn->commit();
    
    echo json_encode([
        "success" => true,
        "message" => "Factura creada exitosamente",
        "factura_id" => $factura_id,
        "numero_factura" => $numero_factura,
        "paciente_email" => $cita['paciente_email']
    ]);
    
} catch (Exception $e) {
    $conn->rollBack();
    http_response_code(500);
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}
?>
