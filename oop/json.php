<?php

$beer = new Beer("Pilsen", "Plzensky Prazdroj", 5.5, true);

$json = json_encode($beer);
echo $json;

echo "<pre>";
var_dump($json);
echo "</pre>";

$jsonBeer = '{"name":"Pilsen","brand":"Plzensky Prazdroj","alcohol":5.5,"isStrong":true}';
$objBeer = json_decode($jsonBeer);
echo "<pre>";
var_dump($objBeer);
echo "</pre>";

$arr = [
   "name" => "Pilsen",
   "brand" => "Plzensky Prazdroj",
];

$newJson = json_encode($arr);
echo $newJson;

$newArr = json_decode($newJson, true);
echo "<pre>";
var_dump($newArr);
echo "</pre>";


class Beer {
   public string $name;
   public string $brand;
   public float $alcohol;
   public bool $isStrong;

   public function __construct(string $name, string $brand, float $alcohol, bool $isStrong)
   {
      $this->name = $name;
      $this->brand = $brand;
      $this->alcohol = $alcohol;
      $this->isStrong = $isStrong;
   }
}
