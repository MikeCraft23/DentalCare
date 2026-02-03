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

    error_log("Login Admin - Raw input: " . $raw_input);
    error_log("Login Admin - Email: " . ($data->email ?? 'null'));

    if (!empty($data->email) && !empty($data->password)) {
        
        $query = "SELECT id, nombre, email, password FROM administradores WHERE email = :email";
        $stmt = $db->prepare($query);
        $stmt->bindParam(":email", $data->email);
        $stmt->execute();
        
        error_log("Login Admin - Rows found: " . $stmt->rowCount());
        
        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            error_log("Login Admin - User found: " . $row['nombre']);
            
            if (password_verify($data->password, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_type'] = 'admin';
                $_SESSION['user_name'] = $row['nombre'];
                
                http_response_code(200);
                echo json_encode([
                    "success" => true,
                    "message" => "Login exitoso",
                    "user_id" => $row['id'],
                    "user_name" => $row['nombre'],
                    "user_type" => "admin"
                ]);
                exit;
            } else {
                http_response_code(401);
                echo json_encode([
                    "success" => false, 
                    "message" => "Contraseña incorrecta"
                ]);
                exit;
            }
        } else {
            http_response_code(401);
            echo json_encode([
                "success" => false, 
                "message" => "Usuario no encontrado"
            ]);
            exit;
        }
        
    } else {
        http_response_code(400);
        echo json_encode([
            "success" => false, 
            "message" => "Datos incompletos - Email y contraseña son requeridos"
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
