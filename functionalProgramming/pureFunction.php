<?php

class Counter {

   public int $count = 0;
}

$counter = new Counter();

function show(Counter $counter) : string 
{
   $counter->count++;
   return $counter->count . "<br>";
}

function add($a, $b) {
   return $a + $b;
} 

echo add(1, 3);