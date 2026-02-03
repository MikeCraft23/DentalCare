<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$id = isset($_GET['id']) ? $_GET['id'] : null;

if ($id) {
    $query = "SELECT * FROM pacientes WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $id);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        $paciente = $stmt->fetch(PDO::FETCH_ASSOC);
        unset($paciente['password']);
        echo json_encode(array("success" => true, "data" => $paciente));
    } else {
        http_response_code(404);
        echo json_encode(array("success" => false, "message" => "Paciente no encontrado"));
    }
} else {
    http_response_code(400);
    echo json_encode(array("success" => false, "message" => "ID requerido"));
}
?>
