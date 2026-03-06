<?php

$const = 10;

$some = function(float $a, float $b) use($const): float {
   return $a + $b + $const;
};

$sum = fn(float $a, float $b): float => $a + $b;

function mul(float $a, float $b): float {
   return $a * $b;
}

function show(callable $fn, float $a, float $b) {
   echo $fn($a, $b);
}

show($some, 1, 2);
// show("mul", 1, 2);


 