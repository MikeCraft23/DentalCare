<?php
session_start();

// Prevent PHP warnings/errors from being rendered as HTML in responses
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
error_reporting(E_ALL);

header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

require_once __DIR__ . '/../config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();

    if (!$db) {
        throw new Exception('Database connection failed');
    }

    $data = json_decode(file_get_contents("php://input"), true);

    if (!$data || empty($data['email']) || empty($data['password'])) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Datos inválidos"]);
        exit;
    }

    $email = $data['email'];
    $password = $data['password'];

    // PACIENTE
    $stmt = $db->prepare("SELECT id, nombre, password FROM pacientes WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_type'] = 'paciente';

        echo json_encode([
            "success" => true,
            "user_type" => "paciente",
            "user_id" => $user['id'],
            "user_name" => $user['nombre'],
            // Ruta relativa desde public/login.html -> public/paciente/dashboard.html
            "redirect" => "paciente/dashboard.html"
        ]);
        exit;
    }

    // ADMIN
    $stmt = $db->prepare("SELECT id, nombre, password FROM administradores WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_type'] = 'admin';

        echo json_encode([
            "success" => true,
            "user_type" => "admin",
            "user_id" => $user['id'],
            "user_name" => $user['nombre'],
            // Ruta relativa desde public/login.html -> public/admin/dashboard.html
            "redirect" => "admin/dashboard.html"
        ]);
        exit;
    }

    http_response_code(401);
    echo json_encode(["success" => false, "message" => "Credenciales incorrectas"]);

} catch (Exception $e) {
    // Log full error server-side
    error_log('login.php error: ' . $e->getMessage());

    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Error interno del servidor"]);
    exit;
}
