<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "127.0.0.1";
$username = "root";
$password = "";
$database = "aviation_db";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    header('Content-Type: application/json');
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed",
        "error" => $conn->connect_error
    ]);
    exit;
}

$conn->set_charset("utf8");

?>