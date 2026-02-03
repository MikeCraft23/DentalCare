<?php
session_start();
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

include_once '../config/database.php';

// Código de seguridad para registrar admins
define('CODIGO_SEGURIDAD', 'DENTAL2024');

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db === null) {
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "message" => "Error de conexión a la base de datos. Verifica que MySQL esté corriendo en el puerto 3307 y que la base de datos 'dental_crm' exista."
        ]);
        exit;
    }

    $raw_input = file_get_contents("php://input");
    $data = json_decode($raw_input);

    error_log("Registro Admin - Raw input: " . $raw_input);
    error_log("Registro Admin - Nombre: " . ($data->nombre ?? 'null'));
    error_log("Registro Admin - Email: " . ($data->email ?? 'null'));

    if (!empty($data->nombre) && !empty($data->email) && !empty($data->password) && !empty($data->codigo)) {
        
        // Verificar código de seguridad
        if ($data->codigo !== CODIGO_SEGURIDAD) {
            http_response_code(403);
            echo json_encode(["success" => false, "message" => "Código de seguridad incorrecto"]);
            exit;
        }
        
        // Verificar si el email ya existe
        $query = "SELECT id FROM administradores WHERE email = :email";
        $stmt = $db->prepare($query);
        $stmt->bindParam(":email", $data->email);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Este correo ya está registrado"]);
            exit;
        }
        
        $password_hash = password_hash($data->password, PASSWORD_BCRYPT);
        
        error_log("Registro Admin - Password hash generado: " . $password_hash);
        
        $especialidad = $data->especialidad ?? 'Odontología General';
        
        $query = "INSERT INTO administradores (nombre, email, password, especialidad) VALUES (:nombre, :email, :password, :especialidad)";
        $stmt = $db->prepare($query);
        
        $stmt->bindParam(":nombre", $data->nombre);
        $stmt->bindParam(":email", $data->email);
        $stmt->bindParam(":password", $password_hash);
        $stmt->bindParam(":especialidad", $especialidad);
        
        if ($stmt->execute()) {
            $new_id = $db->lastInsertId();
            error_log("Registro Admin - Usuario creado con ID: " . $new_id);
            
            http_response_code(201);
            echo json_encode([
                "success" => true, 
                "message" => "Administrador registrado correctamente",
                "user_id" => $new_id
            ]);
        } else {
            error_log("Registro Admin - Error al ejecutar query: " . print_r($stmt->errorInfo(), true));
            http_response_code(500);
            echo json_encode(["success" => false, "message" => "Error al registrar"]);
        }
        
    } else {
        http_response_code(400);
        echo json_encode([
            "success" => false, 
            "message" => "Datos incompletos - Nombre, email, contraseña y código son requeridos"
        ]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Error del servidor: " . $e->getMessage()
    ]);
}
?>
