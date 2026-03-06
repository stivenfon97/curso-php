<?php


class Add {
   public function __invoke($a, $b) {
      return $a + $b;
   }
}

class Validator {

   private int $min;
   private int $max;
   public $error;

   public function __construct(int $min, int $max) {
      $this->min = $min;
      $this->max = $max;
   }

   public function __invoke($text) {

      $long = strlen($text);

      if ($long < $this->min || $long > $this->max) {
         $this->error = "El texto debe tener entre {$this->min} y {$this->max} caracteres";
         return false;
      }

      return true;
   }
}

$add = new Add();
echo $add(2, 3);

$val = new Validator(5, 10);
if ($val("1341234532345")) {
   echo "El texto es valido";
} else {
   echo $val->error;
}

