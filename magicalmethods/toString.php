<?php

class Car {
   private string $model;
   private string $brand;
   private int $year;

   public function __construct(string $model, string $brand, int $year) {
      $this->model = $model;
      $this->brand = $brand;
      $this->year = $year;
   }

   public function __toString() {
      return "El carro es modelo {$this->model} de la marca {$this->brand} del año {$this->year}";
   }

}

$car = new Car("Mustang", "Ford", 2024);
echo $car;