<?php

header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: X-Requested-With, Content-Type, Accept, Origin");


require_once "../model/Noticia.php";

$noticia=new Noticia();


$idnoticia=isset($_POST["idnoticia"])? limpiarCadena($_POST["idnoticia"]):"";
$titulo=isset($_POST["titulo"])? limpiarCadena($_POST["titulo"]):"";
$contenido=isset($_POST["contenido"])? limpiarCadena($_POST["contenido"]):"";
$tipo=isset($_POST["tipo"])? limpiarCadena($_POST["tipo"]):"";
$resumen=isset($_POST["resumen"])? limpiarCadena($_POST["resumen"]):"";
$dateOfEvent=isset($_POST["date"])? limpiarCadena($_POST["date"]):"";
$headImageUrl=isset($_POST["headImageUrl"])? limpiarCadena($_POST["headImageUrl"]):"";



switch ($_GET["op"]){

	case 'registrar':

		if(empty($idnoticia)){ // si no hay imagen antigua guardamos
			$rspta=$noticia->guardar($tipo,$titulo,$resumen,$contenido,$headImageUrl,$dateOfEvent);
			echo $rspta ? "true":"false";
		
		}else{ // actualizamos
			$rspta=$noticia->editar($idnoticia,$tipo,$titulo,$resumen,$contenido,$headImageUrl,$dateOfEvent);				
			echo $rspta? "true":"false";
		}

	break;


	case 'eliminar':
	
		$rspta=$noticia->eliminar($idnoticia);
		echo $rspta ? "true" : "false";

	break;


	case 'buscar':

		$rspta=$noticia->buscar($idnoticia);
		$dataJson=array(
			"newId"=>$rspta["newId"],
			"title"=>htmlspecialchars_decode($rspta["title"]),
			"abstract"=>htmlspecialchars_decode($rspta["abstract"]),
			"content"=>htmlspecialchars_decode($rspta["body"]),
			"headImageUrl" => htmlspecialchars_decode($rspta["headImageUrl"]),
			"date" => htmlspecialchars_decode($rspta["date"]),
			"dateOfEvent" => htmlspecialchars_decode($reg["dateOfEvent"])
		   );
		echo json_encode($dataJson);

	break;


	case 'search':

		$rspta=$noticia->buscar($idnoticia);
		echo json_encode($rspta);

	break;



	case 'listar':
		$rspta=$noticia->listar();
 		//Vamos a declarar un array
 		$data= Array();

 		while ($reg=$rspta->fetch_object()){
				
 			$data[]=array(
					
				   "0"=>'<a class="btn btn-success" type="button" onclick="buscar('.$reg->newId.');"  style="width:40px;margin:0px 5px 4px 5px;margin-left:5px;"><i class="fas fa-edit"></i></a>'.
				   '<a class="btn btn-danger" type="button" onclick="eliminar('.$reg->newId.');"  style="width:40px;margin:0px 5px 4px 5px;margin-left:5px;"><i class="fas fa-window-close"></i></a>',
				   "1"=>$reg->category,
				   "2"=>$reg->title,
				   "3"=>$reg->abstract

 				);
 		}
 		$results = array(
 			"sEcho"=>1, //Información para el datatables
 			"iTotalRecords"=>count($data), //enviamos el total registros al datatable
 			"iTotalDisplayRecords"=>count($data), //enviamos el total registros a visualizar
 			"aaData"=>$data);
 		echo json_encode($results);

	break;


	case 'listar-noticias-web':
		header('Content-Type: application/json');
		$page = $_POST["page"];
		$toPage = $page+4;
		$rspta=$noticia->listarFilterNews("NOTICIA",$page,$toPage);
 		//Vamos a declarar un array
 		$data= Array();

 		while ($reg=$rspta->fetch_object()){

			$dataJson=array(
			 "newId"=>$reg->newId,
			 "category"=>$reg->category,
			 "title"=>htmlspecialchars_decode($reg->title),
			 "abstract"=>htmlspecialchars_decode($reg->abstract),
			 "content"=>htmlspecialchars_decode($reg->body),
			 "headImageUrl" => htmlspecialchars_decode($reg->headImageUrl),
			 "date" => htmlspecialchars_decode($reg->date)
			);
			$data[] = ($dataJson);
 		}
 	
 		echo json_encode($data);

	break;

	case 'listar-eventos-web':
		header('Content-Type: application/json');
		$page = $_POST["page"];
		$toPage = $page+3;
		$rspta=$noticia->listarFilterEvents("EVENTO",$page,$toPage);
 		//Vamos a declarar un array
 		$data= Array();

 		while ($reg=$rspta->fetch_object()){

			$dataJson=array(
			 "newId"=>$reg->newId,
			 "category"=>$reg->category,
			 "title"=>htmlspecialchars_decode($reg->title),
			 "abstract"=>htmlspecialchars_decode($reg->abstract),
			 "content"=>htmlspecialchars_decode($reg->body),
			 "headImageUrl" => htmlspecialchars_decode($reg->headImageUrl),
			 "date" => htmlspecialchars_decode($reg->date)
			);
			$data[] = ($dataJson);
 		}
 	
 		echo json_encode($data);

	break;



}
?>
