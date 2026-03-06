<?php

$engine = new Engine("log.txt");

$engine->error("Error message");
$engine->log("el usuario ha hecho lo siguiente");
// $engine->run("name", "some", true);
// Engine::run("name", "some", true);

class Engine {

   public $fileName;

   public function __construct($fileName) {
      $this->fileName = $fileName;
   }

   public function __call($name, $arguments) {
      echo "Llamando al metodo $name " . "con los argumentos: " . implode(", ", $arguments) . "\n";

      $message = $name.": ";
      $message .= $arguments[0]." - ";
      $message .= date("Y-m-d H:i:s") . "\n";

      if (!file_exists($this->fileName)) {
         file_put_contents($this->fileName, "");
      } 

      file_put_contents($this->fileName, $message, FILE_APPEND);
   }

   public static function __callStatic($name, $arguments) {
      echo "Llamando al metodo estatico $name " . "con los argumentos: " . implode(", ", $arguments) . "\n";
   }

}
