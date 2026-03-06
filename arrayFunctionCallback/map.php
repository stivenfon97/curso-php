<?php

require "modelsArray/people.php";
require "modelsArray/functions.php";

use ModelsArray\People;

$people = [
    new People("Alice", 30),
    new People("Bob", 25),
    new People("Charlie", 35)
];

$names = array_map(fn ($person) => $person->name, $people);

show($names);
show($people);

$nameWhitFormat = array_map(fn ($person) => "<b style='color: red'>" . $person->name . "</b>", $people);
show($nameWhitFormat);

$namesWhitNumber = array_map(fn ($person, $index) => ($index + 1) . " - " . $person->name,
                                 $people, array_keys($people));

show($namesWhitNumber);

$namesWhitNumber2 = array_map(fn ($person, $index) => ["id" => ($index + 1), "name" => $person->name],
                                 $people, array_keys($people));

show($namesWhitNumber2);