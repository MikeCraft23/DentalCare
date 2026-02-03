<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID requerido']);
    exit;
}

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    $sql = "UPDATE pacientes SET 
            nombre = :nombre,
            telefono = :telefono,
            fecha_nacimiento = :fecha_nacimiento,
            direccion = :direccion,
            alergias = :alergias,
            enfermedades = :enfermedades,
            medicamentos = :medicamentos
            WHERE id = :id";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':nombre' => $data['nombre'],
        ':telefono' => $data['telefono'],
        ':fecha_nacimiento' => $data['fecha_nacimiento'] ?: null,
        ':direccion' => $data['direccion'],
        ':alergias' => $data['alergias'],
        ':enfermedades' => $data['enfermedades'],
        ':medicamentos' => $data['medicamentos'],
        ':id' => $data['id']
    ]);
    
    echo json_encode(['success' => true, 'message' => 'Perfil actualizado']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
