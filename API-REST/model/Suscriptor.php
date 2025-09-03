<?php

require '../config/Conexion.php';

Class Suscriptor{


public function __construct()
{
}

public function guardarSuscriptor($nombre,$correo){
  $sql="INSERT INTO suscriptor values(null,'$nombre','$correo')";
  return ejecutarConsulta($sql);
}



}

 ?>
