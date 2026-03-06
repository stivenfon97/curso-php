<?php

class Location {
   public float $x;
   public float $y;

   public function __construct(float $x, float $y) {
      $this->x = $x;
      $this->y = $y;
   }

   public function getX(): float { return $this->x; }
   public function getY(): float { return $this->y; }

   public function move(float $x, float $y): Location { 
      $location = new Location($this->x + $x, $this->y + $y);
      return $location;
   }
}

$location = new Location(2, 0);
$locationNew = $location->move(1, 1);

echo $location->getX() . " " . $location->getY() . "<br>";
echo $locationNew->getX() . " " . $locationNew->getY() . "<br>";
