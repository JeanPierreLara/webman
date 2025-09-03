<?php

header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: X-Requested-With, Content-Type, Accept, Origin");

require_once "../model/Galeria.php";

$galeria=new Galeria();

$galleryId=isset($_POST["galleryId"])? limpiarCadena($_POST["galleryId"]):"";
$fileName=isset($_POST["fileName"])? limpiarCadena($_POST["fileName"]):"";
$path=isset($_POST["path"])? limpiarCadena($_POST["path"]):"";
$url=isset($_POST["url"])? limpiarCadena($_POST["url"]):"";
$file=isset($_POST["file"])? limpiarCadena($_POST["file"]):"";

switch ($_GET["op"]){

	case 'registrar':

		if(!file_exists($_FILES['file']['tmp_name']) || !is_uploaded_file($_FILES['file']['tmp_name'])) // si el archivo no esta cargo o no existe
		{
			$file="";
			echo  "no se pudo actualizar la foto"; 
		}
		else
		{
			$ext = explode(".", $_FILES["file"]["name"]); //  obtenemos la extencion de la foto
			$imagen = $fileName . '.' . end($ext); // la variable foto toma un nuevo nombre.extension
			move_uploaded_file($_FILES["file"]["tmp_name"], "../../assets/galeria/" . $imagen); // mover a la capeta files del servidor con un nombre diferente

			$rspta=$galeria->registrar($imagen,"assets/galeria/","https://municipalidad-ongon.imbamanager.com/assets/galeria/".$imagen);
			echo $rspta ? "true":"false";
		}

	break;

	case 'listar':

		$rspta=$galeria->listar();
 		$data= Array();
 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(
       			"0"=>$reg->galleryId,
       			"1"=>$reg->name,
				"2"=>$reg->path,
				"3"=>$reg->url
 			);
 		}
 		echo json_encode($data);

	break;

	case 'eliminar':

		$fileNameExtension = $_POST["fileNameExtension"];
		unlink("../../assets/galeria/".$fileNameExtension);
		$rspta=$galeria->eliminar($galleryId);
		echo $rspta ? "true":"false";
	
	break;

	case 'cambiarNombre':
		$rspta=$galeria->cambiarNombre($galleryId,$fileName);
		echo $rspta ? "true":"false";
	
	break;


}
?>
