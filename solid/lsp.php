<?php

interface ISendProject {
   public function send();
}

interface ISendMail {
   public function send();
}

class SendMail implements ISendMail {
   public function send()
   {
      echo "Se envía el correo <br>";
   }
}

class Project {
   public function create()
   {
      echo "Se crea el proyecto <br>";
   }
}

class SalesProject extends Project implements ISendProject {

   private ISendMail $sendMail;

   public function __construct(ISendMail $sendMail)
   {
      $this->sendMail = $sendMail;
   }

   public function send()
   {
         echo "Se envía el proyecto de ventas <br>";
         $this->sendMail->send();
   }
}

class InternalProject extends Project {
   public function send()
   {
      throw new Exception("No se puede enviar el proyecto interno");
   }
}

function send(ISendProject $project)
{
   $project->send();
}

send(new SalesProject(new SendMail()));