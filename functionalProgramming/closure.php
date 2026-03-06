<?php

function add(float $number){
   return function (float $number2) use ($number) {
      return $number + $number2;
   };
}

$add = add(10);
echo $add(20);

function hi() {
   $count = 0;

   return function () use (&$count) {
      $count++;
      return $count;
   };
}

$hi = hi();
echo $hi();
echo $hi();