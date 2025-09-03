<?php
//Incluímos inicialmente la conexión a la base de datos
require "../config/Conexion.php";

Class Noticia
{
	//Implementamos nuestro constructor
	public function __construct()
	{

	}

	public function guardar($tipo,$titulo,$resumen,$contenido,$headImageUrl,$dateOfEvent){
		$sql="INSERT INTO new values(null,'$tipo','$titulo','$resumen','$contenido','$headImageUrl',now(),'$dateOfEvent')";
		return ejecutarConsulta($sql);
	}

	public function listar(){
		$sql="SELECT new.*,category.name as category FROM new inner join category on new.categoryId = category.categoryId";
		return ejecutarConsulta($sql);
	}

	public function listarFilterNews($category,$page,$toPage){
		$sql="SELECT  new.*,category.name as category FROM new inner join category on new.categoryId = category.categoryId WHERE category.name='$category' ORDER BY new.date DESC LIMIT $page,$toPage";
		return ejecutarConsulta($sql);
	}

	public function listarFilterEvents($category,$page,$toPage){
		$sql="SELECT new.newId,new.categoryId,new.title,new.abstract,new.body,new.headImageUrl,new.dateOfEvent as date,category.name as category FROM new inner join category on new.categoryId = category.categoryId WHERE category.name='$category' ORDER BY new.date DESC LIMIT $page,$toPage";
		return ejecutarConsulta($sql);
	}

	public function buscar($idnoticia){
		$sql="SELECT * FROM new WHERE newId='$idnoticia'";
		return ejecutarConsultaSimpleFila($sql);
	}

	public function editar($idnoticia,$tipo,$titulo,$resumen,$contenido,$headImageUrl,$dateOfEvent){
		
		$sql="UPDATE new set title='$titulo',abstract='$resumen',body='$contenido',categoryId='$tipo',headImageUrl='$headImageUrl',dateOfEvent='$dateOfEvent' WHERE newId='$idnoticia'";
		return ejecutarConsulta($sql);
	}

	public function eliminar($idnoticia){
		$sql="DELETE from new WHERE newId='$idnoticia'";
		return ejecutarConsulta($sql);
	}



}

?>