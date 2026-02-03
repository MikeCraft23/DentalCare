<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$paciente_id = isset($_GET['paciente_id']) ? $_GET['paciente_id'] : null;

$query = "SELECT h.*, p.nombre as paciente_nombre 
          FROM historial_clinico h 
          JOIN pacientes p ON h.paciente_id = p.id";

if ($paciente_id) {
    $query .= " WHERE h.paciente_id = :paciente_id";
}

$query .= " ORDER BY h.fecha DESC";

$stmt = $db->prepare($query);

if ($paciente_id) {
    $stmt->bindParam(":paciente_id", $paciente_id);
}

$stmt->execute();
$historial = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(array("success" => true, "data" => $historial));
?>
