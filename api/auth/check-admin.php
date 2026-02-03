<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db === null) {
        echo json_encode([
            "success" => false,
            "exists" => false,
            "count" => 0,
            "error" => "No se pudo conectar a la base de datos. Verifica que MySQL esté corriendo en el puerto 3307 y que la base de datos 'dental_crm' exista."
        ]);
        exit;
    }

    $query = "SELECT COUNT(*) as total FROM administradores";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "exists" => $row['total'] > 0,
        "count" => (int)$row['total']
    ]);
} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "exists" => false,
        "count" => 0,
        "error" => "Error: " . $e->getMessage()
    ]);
}
?>
