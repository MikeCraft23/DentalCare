<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';

$conn = getConnection();

if (!$conn) {
    http_response_code(500);
    echo json_encode(array("success" => false, "error" => "Error de conexión a la base de datos"));
    exit;
}

try {
    // Listar todos los doctores/administradores activos
    $query = "SELECT id, nombre, especialidad, telefono, foto_url FROM administradores ORDER BY nombre ASC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    
    $doctores = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(array("success" => true, "data" => $doctores));
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(array("success" => false, "error" => "Error al obtener doctores"));
}
?>
