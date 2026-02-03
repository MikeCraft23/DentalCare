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

$factura_id = $_GET['id'] ?? null;
$cita_id = $_GET['cita_id'] ?? null;

try {
    if ($factura_id) {
        $query = "SELECT f.*, p.nombre as paciente_nombre, p.email as paciente_email, 
                  p.telefono as paciente_telefono, p.direccion as paciente_direccion,
                  c.fecha as cita_fecha, c.hora as cita_hora
                  FROM facturas f
                  JOIN pacientes p ON f.paciente_id = p.id
                  JOIN citas c ON f.cita_id = c.id
                  WHERE f.id = :id";
        $stmt = $conn->prepare($query);
        $stmt->execute([':id' => $factura_id]);
    } elseif ($cita_id) {
        $query = "SELECT f.*, p.nombre as paciente_nombre, p.email as paciente_email, 
                  p.telefono as paciente_telefono, p.direccion as paciente_direccion,
                  c.fecha as cita_fecha, c.hora as cita_hora
                  FROM facturas f
                  JOIN pacientes p ON f.paciente_id = p.id
                  JOIN citas c ON f.cita_id = c.id
                  WHERE f.cita_id = :cita_id";
        $stmt = $conn->prepare($query);
        $stmt->execute([':cita_id' => $cita_id]);
    } else {
        throw new Exception("ID requerido");
    }
    
    $factura = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$factura) {
        echo json_encode(["success" => false, "error" => "Factura no encontrada"]);
        exit;
    }
    
    // Obtener items
    $query = "SELECT fi.*, s.nombre as servicio_nombre 
              FROM factura_items fi
              JOIN servicios s ON fi.servicio_id = s.id
              WHERE fi.factura_id = :factura_id";
    $stmt = $conn->prepare($query);
    $stmt->execute([':factura_id' => $factura['id']]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $factura['items'] = $items;
    
    echo json_encode(["success" => true, "data" => $factura]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}
?>
