<?php

$person = new Person();
echo $person->name = "John";

echo $person->country;
echo $person->address = "123 Main St";
echo $person->address;

class Person {
   public int $id;
   public string $name;
   public array $data = [];

   public function __get($name) {
      // echo "No existe $name en el objeto";
      return $this->data[$name];
   }

   public function __set($name, $value) {
      // echo "No puedes agregar $value a $name";
      $this->data[$name] = $value;
   }

   
}