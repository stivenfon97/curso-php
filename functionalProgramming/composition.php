<?php

function composition($fn1, $fn2) {
   return function ($value) use ($fn1, $fn2) {
      return $fn2($fn1($value));
   };
}

$add = fn($a) => $a + 10;
$mul = fn($a) => $a * 20;

$addMul = composition($add, $mul);
echo $addMul(10);