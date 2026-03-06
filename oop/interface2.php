<?php

interface GetInfo {
   public function getInfo();
}

class Address implements GetInfo {

   protected $address;

   public function __construct($address)
   {
      $this->address = $address;
   }

   public function getInfo()
   {
      return $this->address;
   }
}

class WebSite implements GetInfo {

   protected $url;

   public function __construct($url)
   {
      $this->url = $url;
   }

   public function getInfo()
   {
      return file_get_contents($this->url);
   }
}

function printInfo(GetInfo $info) 
{
   echo $info->getInfo();
}

$address = new Address("Calle 123");
printInfo($address);

$webSite = new WebSite("https://compan.antioquia.gov.co/");
printInfo($webSite);






