<?php
//Incluímos inicialmente la conexión a la base de datos
require "../config/Conexion.php";

Class Usuario
{
	//Implementamos nuestro constructor
	public function __construct()
	{

	}

	public function registrar($codigo,$nombres,$apellidos,$correo,$pass){
		$sql = "INSERT into user values(null,'$codigo','$nombres','$apellidos','$correo','$pass','')";
		return ejecutarConsulta($sql);
	}

	public function buscar($userId){
		$sql = "SELECT * from user WHERE userId='$userId'";
		return ejecutarConsultaSimpleFila($sql);
	}

	public function editar($userId,$codigo,$nombres,$apellidos,$correo,$pass){
		$sql = "UPDATE user set userLogin='$codigo',firstName='$nombres',lastName='$apellidos',email='$correo',password='$pass' WHERE userId='$userId'";
		return ejecutarConsulta($sql);
	}

	public function eliminar($userId){
		$sql = "DELETE from user WHERE userId='$userId'";
		return ejecutarConsulta($sql);
	}


	public function listar(){
		$sql = "SELECT * from user";
		return ejecutarConsulta($sql);
	}

	public function login($codigo,$pass){
		$sql = "SELECT * from user WHERE userLogin='$codigo' AND password='$pass'";
		return ejecutarConsulta($sql);
	}



}

?>
