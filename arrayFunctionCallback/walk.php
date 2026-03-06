<?php

require "modelsArray/people.php";
require "modelsArray/functions.php";

use ModelsArray\People;

$people = [
    new People("Alice", 30),
    new People("Bob", 25),
    new People("Charlie", 35)
];

$numbers = [1, 2, 3, 4, 5];
// show($numbers);

$numbersX2 = array_map(fn($number) => $number * 2, $numbers);
// show($numbersX2);

array_walk($numbers, fn(&$num) => $num *= 2);
show($numbers);

array_walk($numbers, function($num){
      echo "Number: $num <br>";
});