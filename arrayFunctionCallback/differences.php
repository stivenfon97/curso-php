<?php

require "modelsArray/people.php";
require "modelsArray/functions.php";

use ModelsArray\People;

$people1 = [
    new People("Alice", 30),
    new People("Bob", 25),
    new People("Charlie", 35),
    new People("Diana", 28),
];

$people2 = [
    new People("Alice", 30),
    new People("Eve", 22),
    new People("Frank", 40),
    new People("Grace", 33),
];


$differences = array_udiff($people1, $people2, fn($person1, $person2) => $person1->name <=> $person2->name);

show($differences);