<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->nombre) && !empty($data->email) && !empty($data->password) && !empty($data->telefono)) {
    
    // Verificar si el email ya existe
    $check_query = "SELECT id FROM pacientes WHERE email = :email";
    $check_stmt = $db->prepare($check_query);
    $check_stmt->bindParam(":email", $data->email);
    $check_stmt->execute();
    
    if ($check_stmt->rowCount() > 0) {
        http_response_code(400);
        echo json_encode(array("success" => false, "message" => "El email ya está registrado"));
        exit;
    }
    
    $query = "INSERT INTO pacientes (nombre, email, password, telefono, fecha_nacimiento, direccion, alergias, enfermedades_cronicas) 
              VALUES (:nombre, :email, :password, :telefono, :fecha_nacimiento, :direccion, :alergias, :enfermedades)";
    
    $stmt = $db->prepare($query);
    
    $password_hash = password_hash($data->password, PASSWORD_BCRYPT);
    
    $stmt->bindParam(":nombre", $data->nombre);
    $stmt->bindParam(":email", $data->email);
    $stmt->bindParam(":password", $password_hash);
    $stmt->bindParam(":telefono", $data->telefono);
    $stmt->bindParam(":fecha_nacimiento", $data->fecha_nacimiento);
    $stmt->bindParam(":direccion", $data->direccion);
    $stmt->bindParam(":alergias", $data->alergias);
    $stmt->bindParam(":enfermedades", $data->enfermedades);
    
    if ($stmt->execute()) {
        $paciente_id = $db->lastInsertId();
        
        session_start();
        $_SESSION['user_id'] = $paciente_id;
        $_SESSION['user_type'] = 'paciente';
        $_SESSION['user_name'] = $data->nombre;
        
        http_response_code(201);
        echo json_encode(array(
            "success" => true, 
            "message" => "Registro exitoso",
            "user_id" => $paciente_id,
            "redirect" => "agendar-cita.html"
        ));
    } else {
        http_response_code(503);
        echo json_encode(array("success" => false, "message" => "Error al registrar"));
    }
} else {
    http_response_code(400);
    echo json_encode(array("success" => false, "message" => "Datos incompletos"));
}
?>
