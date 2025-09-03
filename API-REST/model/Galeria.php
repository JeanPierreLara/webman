<?php
//Incluímos inicialmente la conexión a la base de datos
require "../config/Conexion.php";

Class Galeria
{
	//Implementamos nuestro constructor
	public function __construct()
	{

	}

	public function registrar($name,$path,$url){
		$sql="INSERT INTO gallery values(null,'$name','$path','$url')";
		return ejecutarConsulta($sql);
	}


	public function listar(){
		$sql="SELECT * from gallery";
		return ejecutarConsulta($sql);
	}

	public function eliminar($id){
		$sql="DELETE from gallery WHERE galleryId='$id'";
		return ejecutarConsulta($sql);
	}


	public function cambiarNombre($galleryId,$fileName){
		$sql="UPDATE gallery SET name='$fileName' WHERE galleryId='$galleryId'";
		return ejecutarConsulta($sql);
	}
}

?>
