<?php

header('Content-Type: application/json');

$arr = [
   [
      "id" => 1,
      "name" => "Item 1",
      "description" => "This is the first item."
   ],
   [
      "id" => 2,
      "name" => "Item 2",
      "description" => "This is the second item."
   ],
   [
      "id" => 3,
      "name" => "Item 3",
      "description" => "This is the third item."
   ]
];

if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
   echo "HTTP PUT request received.\n";

   $data = json_decode(file_get_contents('php://input'), true);

   extract((array) $data);

   if ($data != null && isset($id) && isset($name)) {
      $index = get($id, $arr);

      if ($index >= 0) {
         $arr[$index]['name'] = $name;
         $arr[$index]['description'] = $description ?? $arr[$index]['description'];

         http_response_code(200);
         echo json_encode([
            "message" => "Item updated successfully!",
            "timestamp" => date("Y-m-d H:i:s"),
            "method" => $_SERVER['REQUEST_METHOD'],
            "path" => $_SERVER['REQUEST_URI'],
            "data" => $arr[$index]
         ]);
      } else {
         http_response_code(404);
         echo json_encode(["error" => "No existe el identificador." . $id]);
      }
   } else {
      http_response_code(400);
      echo json_encode(["error" => "Informacion erronea."]);
   }
} else {
   http_response_code(405);
   echo json_encode(["error" => "This script only handles PUT requests."]);
}

function get(int $id, array $arr)
{
   for ($i = 0; $i < count($arr); $i++) {
      if ($arr[$i]['id'] === $id) return $i;
   }

   return -1;
}
