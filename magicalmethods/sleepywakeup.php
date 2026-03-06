<?php

class Animal {
   public string $name;
   public int $age;
   public string $color;

   public function __sleep() {
      return ["name", "age"];
   }

   public function __wakeup() {
      $this->color = "negro";
      $this->some();
   }

   public function some() {
      echo "el color es: ".$this->color."<br>";
   }
}

$duck = new Animal();
$duck->name = "pato";
$duck->age = 10;
$duck->color = "negro";

$s = serialize($duck);

echo $s."<br>";

echo "========================================================"."<br>";

$obj = unserialize($s);
print_r($obj);