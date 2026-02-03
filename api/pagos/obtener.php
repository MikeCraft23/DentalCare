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
    $stmt = $conn->prepare("SELECT * FROM pagos WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $pago = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($pago) {
        echo json_encode(['success' => true, 'data' => $pago]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Pago no encontrado']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
