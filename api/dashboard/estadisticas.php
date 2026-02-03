<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Total pacientes
$query = "SELECT COUNT(*) as total FROM pacientes";
$stmt = $db->prepare($query);
$stmt->execute();
$totalPacientes = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Citas hoy
$query = "SELECT COUNT(*) as total FROM citas WHERE fecha = CURDATE()";
$stmt = $db->prepare($query);
$stmt->execute();
$citasHoy = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Citas pendientes
$query = "SELECT COUNT(*) as total FROM citas WHERE estado IN ('pendiente', 'confirmada') AND fecha >= CURDATE()";
$stmt = $db->prepare($query);
$stmt->execute();
$citasPendientes = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Ingresos del mes
$query = "SELECT COALESCE(SUM(monto), 0) as total FROM pagos WHERE estado = 'pagado' AND MONTH(fecha_pago) = MONTH(CURDATE()) AND YEAR(fecha_pago) = YEAR(CURDATE())";
$stmt = $db->prepare($query);
$stmt->execute();
$ingresosMes = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Citas por estado
$query = "SELECT estado, COUNT(*) as total FROM citas GROUP BY estado";
$stmt = $db->prepare($query);
$stmt->execute();
$citasPorEstado = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Citas recientes
$query = "SELECT c.*, p.nombre as paciente_nombre, s.nombre as servicio_nombre 
          FROM citas c 
          JOIN pacientes p ON c.paciente_id = p.id 
          JOIN servicios s ON c.servicio_id = s.id 
          ORDER BY c.created_at DESC LIMIT 10";
$stmt = $db->prepare($query);
$stmt->execute();
$citasRecientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(array(
    "success" => true,
    "data" => array(
        "total_pacientes" => $totalPacientes,
        "citas_hoy" => $citasHoy,
        "citas_pendientes" => $citasPendientes,
        "ingresos_mes" => $ingresosMes,
        "citas_por_estado" => $citasPorEstado,
        "citas_recientes" => $citasRecientes
    )
));
?>
