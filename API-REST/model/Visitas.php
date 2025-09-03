<?php

header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: X-Requested-With, Content-Type, Accept, Origin");
//Incluímos inicialmente la conexión a la base de datos
require "../config/Conexion.php";

Class Visitas
{
	//Implementamos nuestro constructor
	public function __construct()
	{

	}


	//Implementar un método para listar los registros
	public function listar()
	{
		$sql="SELECT * FROM visitas";
		return ejecutarConsulta($sql);
	}

	public function guardar($pagina,$ip,$pais,$ciudad,$zona,$origen)
	{
		$sql="INSERT INTO visitas values(null,'$pagina',now(),now(),'$ip','$pais','$ciudad','$zona','$origen')";
		return ejecutarConsulta($sql);
	}


}

?>
