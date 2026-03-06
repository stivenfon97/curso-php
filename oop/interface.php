<?php

interface SendInterface {
   public function send(string $message);
}

interface SaveInterface {
   public function save();
}

class Document implements SendInterface, SaveInterface {

   public function send(string $message) {
      echo "Se envia la venta ".$message;
   }

   public function save() {
      echo "Se guarda la venta en la nube";
   }
}

class BeerRepository implements SaveInterface {
   public function save() {
      echo "Se guarda la cerveza en la DB";
   }
}

class SaveProcess {

   private SaveInterface $saveInterface;

   public function __construct(SaveInterface $saveInterface) {
      $this->saveInterface = $saveInterface;
   }

   public function keep() {
      echo "Hacemos algo antes <br>";
      $this->saveInterface->save();
      echo "<br>";
      echo "Hacemos algo despues <br>";
   }
}

$beerRepository = new BeerRepository();
$document = new Document();

$saveProcess = new SaveProcess($beerRepository);
$saveProcess->keep();

$saveProcess = new SaveProcess($document);
$saveProcess->keep();


