<?php

echo "HTTP GET request received.\n";

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode([
        "message" => "Hello, World!",
        "timestamp" => date("Y-m-d H:i:s"),
        "method" => $_SERVER['REQUEST_METHOD'],
        "path" => $_SERVER['REQUEST_URI']
    ]);
} else {
   http_response_code(404);
   echo json_encode(["error" => "This script only handles GET requests."]);
}