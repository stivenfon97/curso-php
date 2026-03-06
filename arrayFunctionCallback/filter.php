<?php

require "modelsArray/people.php";
require "modelsArray/functions.php";

use ModelsArray\People;

$people = [
    new People("Alice", 30),
    new People("Bob", 25),
    new People("Charlie", 35)
];

$greater25Years = array_filter($people, fn($person) => $person->age > 25);
show($greater25Years);

$whitoutPedro = array_filter($people, fn($person) => $person->name !== "Bob");
show($whitoutPedro);