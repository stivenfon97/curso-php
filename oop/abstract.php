<?php

$beer = new Beer("Cerveza", 13.5);

function showInfo(Product $product){
   echo $product->getName();
   echo "<br>";
   echo "$ " . $product->calculatePrice();
}

showInfo($beer);

abstract class Product {
   protected string $name;
   protected float $price;

   abstract public function calculatePrice(): float;

   public function getName(): string
   {
      return $this->name;
   }
}

class Beer extends Product {

   const TAX = 1.1;
   
   public function __construct(string $name, float $price)
   {
      $this->name = $name;
      $this->price = $price;
   }
   
   public function calculatePrice(): float
   {
      return $this->price * self::TAX;
   }

}