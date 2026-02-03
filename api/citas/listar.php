<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';

$conn = getConnection();

if (!$conn) {
    http_response_code(500);
    echo json_encode(array("success" => false, "error" => "Error de conexión"));
    exit;
}

$paciente_id = isset($_GET['paciente_id']) ? $_GET['paciente_id'] : null;
$doctor_id = isset($_GET['doctor_id']) ? $_GET['doctor_id'] : null;  // Agregado filtro por doctor
$fecha = isset($_GET['fecha']) ? $_GET['fecha'] : null;
$estado = isset($_GET['estado']) ? $_GET['estado'] : null;

$query = "SELECT c.*, p.nombre as paciente_nombre, p.telefono as paciente_telefono, p.email as paciente_email,
          s.nombre as servicio_nombre, s.precio as servicio_precio,
          a.nombre as doctor_nombre, a.especialidad as doctor_especialidad
          FROM citas c 
          JOIN pacientes p ON c.paciente_id = p.id 
          JOIN servicios s ON c.servicio_id = s.id 
          JOIN administradores a ON c.doctor_id = a.id
          WHERE 1=1";

if ($paciente_id) {
    $query .= " AND c.paciente_id = :paciente_id";
}
if ($doctor_id) {
    $query .= " AND c.doctor_id = :doctor_id";
}
if ($fecha) {
    $query .= " AND c.fecha = :fecha";
}
if ($estado) {
    $query .= " AND c.estado = :estado";
}

$query .= " ORDER BY c.fecha DESC, c.hora ASC";

$stmt = $conn->prepare($query);

if ($paciente_id) {
    $stmt->bindParam(":paciente_id", $paciente_id);
}
if ($doctor_id) {
    $stmt->bindParam(":doctor_id", $doctor_id);
}
if ($fecha) {
    $stmt->bindParam(":fecha", $fecha);
}
if ($estado) {
    $stmt->bindParam(":estado", $estado);
}

$stmt->execute();
$citas = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(array("success" => true, "data" => $citas));
?>
