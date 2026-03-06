<?php

function show($array) {
   print("<pre>");
   var_dump($array);
   echo "<hr>";
   print_r($array);
   print("</pre>");
   echo "<hr style='border: 1px solid red;'>";
}