<?php
session_start();
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

include_once '../config/database.php';

$conn = getConnection();

if (!$conn) {
    http_response_code(500);
    echo json_encode(array("success" => false, "message" => "Error de conexión"));
    exit;
}

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->paciente_id) && !empty($data->servicio_id) && !empty($data->doctor_id) && !empty($data->fecha) && !empty($data->hora)) {
    
    $check_query = "SELECT id FROM citas WHERE fecha = :fecha AND hora = :hora AND doctor_id = :doctor_id AND estado != 'cancelada'";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bindParam(":fecha", $data->fecha);
    $check_stmt->bindParam(":hora", $data->hora);
    $check_stmt->bindParam(":doctor_id", $data->doctor_id);
    $check_stmt->execute();
    
    if ($check_stmt->rowCount() > 0) {
        http_response_code(400);
        echo json_encode(array("success" => false, "message" => "Horario no disponible para este doctor"));
        exit;
    }
    
    $query = "INSERT INTO citas (paciente_id, servicio_id, doctor_id, fecha, hora, notas) 
              VALUES (:paciente_id, :servicio_id, :doctor_id, :fecha, :hora, :notas)";
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(":paciente_id", $data->paciente_id);
    $stmt->bindParam(":servicio_id", $data->servicio_id);
    $stmt->bindParam(":doctor_id", $data->doctor_id);
    $stmt->bindParam(":fecha", $data->fecha);
    $stmt->bindParam(":hora", $data->hora);
    $stmt->bindParam(":notas", $data->notas);
    
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(array(
            "success" => true, 
            "message" => "Cita agendada exitosamente",
            "cita_id" => $conn->lastInsertId()
        ));
    } else {
        http_response_code(503);
        echo json_encode(array("success" => false, "message" => "Error al crear cita"));
    }
} else {
    http_response_code(400);
    echo json_encode(array("success" => false, "message" => "Datos incompletos. Se requiere doctor, servicio, fecha y hora."));
}
?>
