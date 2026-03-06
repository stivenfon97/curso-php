<?php


class Discount
{
   protected $discount = 0;

   public function __construct($discount)
   {
      $this->discount = $discount;
   }

   public function getDiscount($price)
   {
      echo "Se aplica descuento <br>";
      return $price * $this->discount;
   }
}

class SpecialDiscount extends Discount {
   const SPECIAL_DISCOUNT = 2;

   public function getDiscount($price)
   {
      echo "Se aplica descuento especial <br>";
      return $price * $this->discount * self::SPECIAL_DISCOUNT;
   }
}

$discount = new SpecialDiscount(0.1);
echo $discount->getDiscount(100);
