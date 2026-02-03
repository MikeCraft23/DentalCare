<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../config/database.php';

$conn = getConnection();

if (!$conn) {
    echo json_encode(['success' => false, 'error' => 'Error de conexión']);
    exit;
}

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'error' => 'ID requerido']);
    exit;
}

try {
    $stmt = $conn->prepare("SELECT * FROM servicios WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $servicio = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($servicio) {
        echo json_encode(['success' => true, 'data' => $servicio]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Servicio no encontrado']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
