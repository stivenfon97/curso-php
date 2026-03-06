<?php

class User {
   private string $name;
   private string $email;
   private  $password;

   public function __construct(string $name, string $email, string $password) {
      $this->name = $name;
      $this->email = $email;
      $this->password = $password;
   }

   public function __serialize() {
      return [
         "name" => strtoupper($this->name),
         "email" => strtolower($this->email),
      ];
   }

   public function __unserialize(array $data) {
      $this->name = $data["name"];
      $this->email = $data["email"];
      $this->password = null;
   }

}

$user = new User("Juan", "juan@gmail.com", "123456");
$s = serialize($user);

echo $s."<br>";

echo "========================================================"."<br>";

$obj = unserialize($s);
print_r($obj);