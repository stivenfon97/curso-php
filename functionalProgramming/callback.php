<?php

$numbers = [1, 2, 3, 4, 5, 6];

function process(array $array, callable $fn): array {
   $newArray = [];

   foreach ($array as $element) {
      $newElement = $fn($element);
      $newArray[] = $newElement;
   }

   return $newArray;
}

$result = process($numbers, fn($item) => $item * 2);
print_r($result);
