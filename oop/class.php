<?php
declare(strict_types=1);

$sale = new Sale(10.5, date('Y-m-d'));
// $sale2 = new Sale(10.5, date('Y-m-d'));
$onlineSale = new OnlineSale(10.5, date('Y-m-d'), "Paypal");
echo $onlineSale->createInvoice();
echo "<br>";
echo $onlineSale->showInfo();
// echo Sale::$count;
// echo Sale::resetCount();
// echo "<br>";
// $sale = new Sale(10.5, date('Y-m-d'));
// echo Sale::$count;
// print_r($sale);
// echo "<br>";
// echo $sale->createInvoice();
// echo "<br>";
// $concept = new Concept("Concept 1", 10);
// $sale->addConcept($concept);
// echo "<br>";
// print_r($sale->concepts);

class Sale {
   public float $total;
   public string $date;
   public array $concepts;
   public static $count;

   public function __construct(float $total, string $date) {
      $this->total = $total;
      $this->date = $date;
      $this->concepts = [];
      self::$count++;
   }

   public function addConcept(Concept $concept) {
      $this->concepts[] = $concept;
   }

   public function __destruct() {
      // echo "Object destroyed";
   }

   public static function resetCount() {
      self::$count = 0;
   }

   public function createInvoice():string
   {
      return "Invoice created";
   }
}

class OnlineSale extends Sale {
   public string $paymentMethod;

   public function __construct(float $total, string $date, string $paymentMethod) {
      parent::__construct($total, $date);
      $this->paymentMethod = $paymentMethod;
   }

   public function showInfo(): string
   {
      return "La venta tiene un monto de: $this->total y se pago con: $this->paymentMethod";
   }
}

class Concept {
   public string $description;
   public float $amount;

   public function __construct(string $description, int|float $amount) {
      $this->description = $description;
      $this->amount = $amount;
   }
} 