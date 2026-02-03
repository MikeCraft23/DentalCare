<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$search = isset($_GET['search']) ? $_GET['search'] : '';

$query = "SELECT id, nombre, email, telefono, fecha_nacimiento, direccion, alergias, enfermedades_cronicas, created_at 
          FROM pacientes WHERE 1=1";

if ($search) {
    $query .= " AND (nombre LIKE :search OR email LIKE :search OR telefono LIKE :search)";
}

$query .= " ORDER BY created_at DESC";

$stmt = $db->prepare($query);

if ($search) {
    $searchParam = "%$search%";
    $stmt->bindParam(":search", $searchParam);
}

$stmt->execute();
$pacientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(array("success" => true, "data" => $pacientes));
?>
