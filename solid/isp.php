<?php

interface CrudBaseInterface {
   public function create();
   public function read();
}

interface UpdateCrudInterface {
   public function update();
}

interface DeleteCrudInterface {
   public function delete();
}

interface GeneralCrudInterface extends CrudBaseInterface, UpdateCrudInterface, DeleteCrudInterface {
}

class UserCrud implements GeneralCrudInterface {
   public function create() {
      echo "Se crea el usuario <br>";
   }
   public function read() {
      echo "Se lee el usuario <br>";
   }
   public function update() {
      echo "Se actualiza el usuario <br>";
   }
   public function delete() {
      echo "Se elimina el usuario <br>";
   }
}

class SalesCrud implements CrudBaseInterface, DeleteCrudInterface {
   public function create() {
      echo "Se crea el usuario de ventas <br>";
   }
   public function read() {
      echo "Se lee el usuario de ventas <br>";
   }
   public function delete() {
      echo "Se elimina el usuario de ventas <br>";
   }
}

function general(GeneralCrudInterface $crud){
   $crud->create();
   $crud->read();
   $crud->update();
   $crud->delete();
}

function get(CrudBaseInterface $crud){
   $crud->read();
}

general(new UserCrud());
get(new SalesCrud());