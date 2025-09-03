<?php

header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: X-Requested-With, Content-Type, Accept, Origin");

require_once "../model/Contacto.php";

$contacto=new Contacto();

$nombre=isset($_POST['nombre'])? limpiarCadena($_POST['nombre']): "" ;
$apellidos=isset($_POST['apellidos'])? limpiarCadena($_POST['apellidos']): "" ;
$correo=isset($_POST["correo"])? limpiarCadena($_POST["correo"]):"";
$telefono=isset($_POST["telefono"])? limpiarCadena($_POST["telefono"]):"";
$observacion=isset($_POST["observacion"])? limpiarCadena($_POST["observacion"]):"";
$fecha=isset($_POST["fecha"])? limpiarCadena($_POST["fecha"]):"";


switch ($_GET["op"]){

	case 'registrar':
		$rspta=$contacto->agregar($nombre,$apellidos,$correo,$telefono,$observacion);
		echo $rspta ? "true":"false";
		//echo $nombre.','.$apellidos.','.$correo;

	break;

	case 'registrar_leads':

		$rspta=$contacto->agregar_de_rrss($nombre,$apellidos,$correo,$telefono,$observacion,$fecha);
		echo $rspta ? "true":"false";
		//echo $nombre.','.$apellidos.','.$correo;

	break;

	case 'listar':
		$rspta=$contacto->listar();
 		//Vamos a declarar un array
 		$data= Array();

 		while ($reg=$rspta->fetch_object()){


 			$data[]=array(
					

       			"0"=>$reg->nombre.' '.$reg->apellidos,
       			"1"=>$reg->correo,
				"2"=>$reg->telefono,
				"3"=>$reg->fecha_registro,
				"4"=>$reg->observacion


 				);
 		}
 		$results = array(
 			"sEcho"=>1, //Información para el datatables
 			"iTotalRecords"=>count($data), //enviamos el total registros al datatable
 			"iTotalDisplayRecords"=>count($data), //enviamos el total registros a visualizar
 			"aaData"=>$data);
 		echo json_encode($results);

	break;


	case 'listar_tramites_asesorias':
		$rspta=$contacto->listar_tramites_asesorias();
 		//Vamos a declarar un array
 		$data= Array();

 		while ($reg=$rspta->fetch_object()){


 			$data[]=array(
					

       			"0"=>$reg->nombre.' '.$reg->apellidos,
       			"1"=>$reg->correo,
				"2"=>$reg->observacion,
				"3"=>$reg->fecha_registro


 				);
 		}
 		$results = array(
 			"sEcho"=>1, //Información para el datatables
 			"iTotalRecords"=>count($data), //enviamos el total registros al datatable
 			"iTotalDisplayRecords"=>count($data), //enviamos el total registros a visualizar
 			"aaData"=>$data);
 		echo json_encode($results);

	break;



}
?>
