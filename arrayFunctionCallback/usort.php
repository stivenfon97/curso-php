<?php

require "modelsArray/people.php";
require "modelsArray/functions.php";

use ModelsArray\People;

$people = [
    new People("Alice", 30),
    new People("Bob", 25),
    new People("Charlie", 35)
];

// Operador Nave Espacial
echo (1 <=> 2) ? "1 es menor que 2" : "1 no es menor que 2" . "<br>";
echo (1 <=> 1) ? "1 es menor que 1" : "1 no es menor que 1" . "<br>";
echo (2 <=> 1) ? "2 es mayor que 1" : "2 no es menor que 1" . "<br>";

usort($people, fn($person1, $person2) => $person1->age <=> $person2->age);
show($people);

usort($people, fn($person1, $person2) => $person2->age <=> $person1->age);
show($people);