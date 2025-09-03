<?php
//Incluímos inicialmente la conexión a la base de datos
require "../config/Conexion.php";

Class Contacto
{
	//Implementamos nuestro constructor
	public function __construct()
	{

	}

	public function agregar($nombre,$apellidos,$correo,$telefono,$observacion){
		$sql="INSERT INTO contacto values(null,'$nombre','$apellidos','$correo','$telefono','$observacion',now())";
		return ejecutarConsulta($sql);
	}


	public function agregar_de_rrss($nombres,$correo,$telefono,$observacion,$fecha){
		$sql="INSERT INTO contacto values(null,'$nombre','$apellidos','$correo','$telefono','$observacion','$fecha')";
		return ejecutarConsulta($sql);
	}

	public function listar()
	{
		$sql="SELECT nombre,apellidos,correo,telefono,observacion,fecha_registro FROM contacto where observacion not like '%EMPRENDEDOR%' OR observacion like '%CIUDADANO%'";
		return ejecutarConsulta($sql);
	}

	public function listar_tramites_asesorias()
	{
		$sql="SELECT nombre,apellidos,correo,observacion,fecha_registro FROM contacto where observacion like '%EMPRENDEDOR%' OR observacion like '%CIUDADANO%'";
		return ejecutarConsulta($sql);
	}


}

?>
