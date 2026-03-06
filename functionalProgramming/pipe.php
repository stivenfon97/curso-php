<?php

function showNames(...$names) {
   foreach ($names as $name) {
      echo $name . "<br>";
   }
}


showNames("John", "Jane", "Jim", "Jill");

function pipe(...$funs) {
   return function ($value) use ($funs) {
      foreach ($funs as $fun) {
         $value = $fun($value);
      }
      return $value;
   };
}

$toUpper = fn($value) => strtoupper($value);
$replaceSpace = fn($str) => str_replace(" ", "", $str);
$repalceNumbers = fn($s) => preg_replace('/\d+/u', '', $s);

$myPipe = pipe($toUpper, $replaceSpace, $repalceNumbers);
$result = $myPipe("Hello World 123");
echo $result;