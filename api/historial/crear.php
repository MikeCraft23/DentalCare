<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->paciente_id) && !empty($data->diagnostico)) {
    $query = "INSERT INTO historial_clinico (paciente_id, cita_id, diagnostico, tratamiento, observaciones, fecha) 
              VALUES (:paciente_id, :cita_id, :diagnostico, :tratamiento, :observaciones, :fecha)";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(":paciente_id", $data->paciente_id);
    $stmt->bindParam(":cita_id", $data->cita_id);
    $stmt->bindParam(":diagnostico", $data->diagnostico);
    $stmt->bindParam(":tratamiento", $data->tratamiento);
    $stmt->bindParam(":observaciones", $data->observaciones);
    $fecha = $data->fecha ?? date('Y-m-d');
    $stmt->bindParam(":fecha", $fecha);
    
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(array("success" => true, "message" => "Historial creado", "id" => $db->lastInsertId()));
    } else {
        http_response_code(503);
        echo json_encode(array("success" => false, "message" => "Error al crear historial"));
    }
} else {
    http_response_code(400);
    echo json_encode(array("success" => false, "message" => "Datos incompletos"));
}
?>
