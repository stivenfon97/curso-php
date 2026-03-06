<?php

$a = 10;
unset($a);

if (isset($a)) {
   echo "La variable existe <br>";
} else {
   echo "La variable no existe <br>";
}

$wine = new Wine();

if (isset($wine->name)) {
   echo "La propiedad existe <br>";
} else {
   echo "La propiedad no existe <br>";
}

unset($wine->style);


class Wine {

   public $style;

   private $data = [
      "name" => "Merlot",
   ];

   public function __isset($name) {
      echo "Se comprueba la existencia de $name <br>";
      return isset($this->data[$name]);
   }

   public function __unset($name) {
      echo "Se intenta eliminar la propiedad $name <br>";
   }
}