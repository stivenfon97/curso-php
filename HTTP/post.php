<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "HTTP POST request received.\n";

    $data = json_decode(file_get_contents('php://input'), true);
    
    if ($data) {
        http_response_code(201);
        echo json_encode([
            "message" => "Data received successfully!",
            "timestamp" => date("Y-m-d H:i:s"),
            "method" => $_SERVER['REQUEST_METHOD'],
            "path" => $_SERVER['REQUEST_URI'],
            "data" => $data
        ]);
    } else {
        http_response_code(400);
        echo json_encode(["error" => "Invalid JSON data."]);
    }
} else {
   http_response_code(404);
   echo json_encode(["error" => "This script only handles POST requests."]);
}