<?php
session_start();
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

if (isset($_SESSION['user_id'])) {
    echo json_encode(array(
        "logged_in" => true,
        "user_id" => $_SESSION['user_id'],
        "user_type" => $_SESSION['user_type'],
        "user_name" => $_SESSION['user_name']
    ));
} else {
    echo json_encode(array("logged_in" => false));
}
?>
