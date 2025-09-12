<?php
require_once "../config/Conexion.php";

class Category {
  public function __construct() {}

  public function listar() {
    $sql = "SELECT categoryId, name FROM category ORDER BY name ASC";
    return ejecutarConsulta($sql);
  }

  public function buscar($id) {
    $id = (int)$id;
    $sql = "SELECT categoryId, name FROM category WHERE categoryId = $id";
    return ejecutarConsulta($sql);
  }
}
