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

$fecha = isset($_GET['fecha']) ? $_GET['fecha'] : date('Y-m-d');
$doctor_id = isset($_GET['doctor_id']) ? $_GET['doctor_id'] : null;

// Horarios de atención: 9:00 AM a 6:00 PM
$horarios = ['09:00', '09:30', '10:00', '10:30', '11:00', '11:30', 
             '12:00', '14:00', '14:30', '15:00', '15:30', '16:00', 
             '16:30', '17:00', '17:30'];

$query = "SELECT hora FROM citas WHERE fecha = :fecha AND estado != 'cancelada'";
if ($doctor_id) {
    $query .= " AND doctor_id = :doctor_id";
}

$stmt = $conn->prepare($query);
$stmt->bindParam(":fecha", $fecha);
if ($doctor_id) {
    $stmt->bindParam(":doctor_id", $doctor_id);
}
$stmt->execute();

$ocupados = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $ocupados[] = substr($row['hora'], 0, 5);
}

$disponibles = array_diff($horarios, $ocupados);

echo json_encode(array(
    "success" => true, 
    "fecha" => $fecha,
    "disponibles" => array_values($disponibles)
));
?>
