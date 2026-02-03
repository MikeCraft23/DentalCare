<?php
session_start();
session_destroy();

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

echo json_encode(array("success" => true, "message" => "Sesión cerrada", "redirect" => "index.html"));
?>
