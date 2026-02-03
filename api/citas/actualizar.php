<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT, POST");
header("Access-Control-Allow-Headers: Content-Type");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id)) {
    $fields = [];
    $params = [":id" => $data->id];
    
    if (isset($data->estado)) {
        $fields[] = "estado = :estado";
        $params[":estado"] = $data->estado;
    }
    if (isset($data->fecha)) {
        $fields[] = "fecha = :fecha";
        $params[":fecha"] = $data->fecha;
    }
    if (isset($data->hora)) {
        $fields[] = "hora = :hora";
        $params[":hora"] = $data->hora;
    }
    if (isset($data->notas)) {
        $fields[] = "notas = :notas";
        $params[":notas"] = $data->notas;
    }
    
    if (count($fields) > 0) {
        $query = "UPDATE citas SET " . implode(", ", $fields) . " WHERE id = :id";
        $stmt = $db->prepare($query);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        if ($stmt->execute()) {
            echo json_encode(array("success" => true, "message" => "Cita actualizada"));
        } else {
            http_response_code(503);
            echo json_encode(array("success" => false, "message" => "Error al actualizar"));
        }
    }
} else {
    http_response_code(400);
    echo json_encode(array("success" => false, "message" => "ID de cita requerido"));
}
?>
