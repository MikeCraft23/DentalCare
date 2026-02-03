<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../config/database.php';

$conn = getConnection();

if (!$conn) {
    echo json_encode(['success' => false, 'error' => 'Error de conexión a la base de datos']);
    exit;
}

try {
    $where = [];
    $params = [];
    
    if (isset($_GET['estado']) && !empty($_GET['estado'])) {
        $where[] = "p.estado = ?";
        $params[] = $_GET['estado'];
    }
    
    if (isset($_GET['metodo']) && !empty($_GET['metodo'])) {
        $where[] = "p.metodo_pago = ?";
        $params[] = $_GET['metodo'];
    }
    
    $whereClause = count($where) > 0 ? 'WHERE ' . implode(' AND ', $where) : '';
    
    $sql = "SELECT p.*, pac.nombre as paciente_nombre 
            FROM pagos p 
            JOIN pacientes pac ON p.paciente_id = pac.id 
            $whereClause 
            ORDER BY p.fecha_pago DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $pagos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['success' => true, 'data' => $pagos]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
