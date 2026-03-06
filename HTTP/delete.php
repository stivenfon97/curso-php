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

if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {

   extract($_GET);
   
   if (isset($id)) {
      $index = get((int)$id, $arr);
      if ($index >= 0) {
         unset($arr[$index]);
         $arr = array_values($arr); // Re-index the array
         echo json_encode(["message" => "Item deleted successfully.", "data" => $arr]);
      } else {
         echo json_encode(["error" => "No se encontro el elemento con id: $id."]);
      }
   } else {
      http_response_code(400);
      echo json_encode(["error" => "Informacion erronea."]);
   }
} else {
   echo json_encode(["error" => "La solicitud no es del metodo DELETE."]);
}

function get(int $id, array $arr)
{
   for ($i = 0; $i < count($arr); $i++) {
      if ($arr[$i]['id'] === $id) return $i;
   }

   return -1;
}