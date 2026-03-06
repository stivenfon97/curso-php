<?php

require "modelsArray/people.php";
require "modelsArray/functions.php";

use ModelsArray\People;

$people = [
    new People("Alice", 30),
    new People("Bob", 25),
    new People("Charlie", 35)
];

show($people);

$sum = array_reduce($people, fn($current, $person) => $current + $person->age, 0);
echo "Total age: $sum";

$namesPipe = array_reduce($people, fn($current, $person) => $current.$person->name." | ", "");
echo "Names: $namesPipe";

$contentHTML = array_reduce($people, fn($current, $person) => $current."<li>{$person->name} ({$person->age})</li>", "<ul>");
$contentHTML.= "</ul>";
echo $contentHTML;