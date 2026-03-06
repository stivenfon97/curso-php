<?php

function add($a, $b) {
   return $a + $b;
}

function addMemo () {
   $memo = [];

   return function($a, $b) use (&$memo) {
      $key = "$a-$b";

      if (isset($memo[$key])) {
         echo "El valor existe en el memo";
         return $memo[$key];
      }

      echo "No existe el valor en el memo, se calcula el valor";
      $memo[$key] = $a + $b;
      return $memo[$key];
   };
}

$addMemo = addMemo();
echo $addMemo(1, 2) . "<br>";
echo $addMemo(1, 2) . "<br>";