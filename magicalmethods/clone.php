<?php

// $array1 = [1, 2, 3];
// $array2 = $array1;
// $array2[] = 4;
// print_r($array1);

class A {
   public string $label;
}

class Some {
   public $name;
   public A $a;

   public function __clone() {
      $this->name = strtoupper($this->name);
      $this->a = clone $this->a;
   }
}

function change (Some $some) {
   $some->name = "Ya no tiene algo, se ha cambiado su valor";
}

$some = new Some();
$some->a = new A();
$some->a->label = "Un Label";
$some->name = "Algo";
$some2 = $some;
$some2->name = "Algo 2";
// echo $some2->name."<br>";
// echo $some->name."<br>";
change($some);
// echo $some->name."<br>";
// echo $some2->name."<br>";

$newSome = clone $some;
$newSome->a->label = "Cambio el label";
echo $newSome->a->label."<br>";
echo $some->a->label."<br>";
// $newSome->name = "Algo 3<br>";
// echo $some->name."<br>";
// echo $newSome->name."<br>";