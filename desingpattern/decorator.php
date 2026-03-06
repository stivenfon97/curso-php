<?php

interface BudgetInterface {
   public function cost(): float;
}

class BasicBudget implements BudgetInterface {

   private int $hours;
   private float $hourlyRate;

   public function __construct(int $hours, float $hourlyRate) {
      $this->hours = $hours;
      $this->hourlyRate = $hourlyRate;
   }

   public function cost(): float {
      return $this->hours * $this->hourlyRate;
   }
}

class BudgetDecorator implements BudgetInterface {
   protected BudgetInterface $budget;

   public function __construct(BudgetInterface $budget) {
      $this->budget = $budget;
   }

   public function cost(): float {
      return $this->budget->cost();
   }
}

class ForeignBudgetDecorator extends BudgetDecorator {

   const EXCHANGE_RATE = 1.5;

   public function cost(): float {
      return parent::cost() * self::EXCHANGE_RATE;
   }
}

class CustomerBudgetDecorator extends BudgetDecorator {

   const DISCOUNT = 0.9;

   public function cost(): float {
      return parent::cost() * self::DISCOUNT;
   }
}

$basicBudget = new BasicBudget(10, 100);
echo "Basic Budget Cost: $" . $basicBudget->cost() . "<br>";
$foreignBudget = new ForeignBudgetDecorator($basicBudget);
echo "Foreign Budget Cost: $" . $foreignBudget->cost() . "<br>";
$customerBudget = new CustomerBudgetDecorator($foreignBudget);
echo "Customer Budget Cost: $" . $customerBudget->cost() . "<br>";