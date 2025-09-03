<?php

header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: X-Requested-With, Content-Type, Accept, Origin");


require_once "../model/Visitas.php";
require_once('geoplugin.class.php');

$geoplugin = new geoPlugin();
$visitas=new Visitas();

$geoplugin->locate();

switch ($_GET["op"]){

	case 'agregar':
		$user_ip = $_SERVER['REMOTE_ADDR'];

		// Iniciamos el handler de CURL y le pasamos la URL de la API externa
		$ch = curl_init("http://api.hostip.info/country.php?ip=$user_ip");

		// Con este comando le pedimos a CURL que, en vez de mostrar
		// el resultado en pantalla, nos lo devuelva como una variable
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

		// Y simplemente hacemos la petición HTTP.
		
		$pagina=$_POST['pagina'];
		$ciudad=$geoplugin->city;
		$zona=$geoplugin->timezone;
		$country_code = $geoplugin->countryName;
		$origen=$_POST['origen'];

		$rspta=$visitas->guardar($pagina,$user_ip,$country_code,$ciudad,$zona,$origen);
		echo $rspta ? "visitante registrada" : "visitante no se pudo registrar".$pagina.','.$user_ip.','.$country_code;


	break;


	case 'listar':
		$rspta=$visitas->listar();
 		//Vamos a declarar un array
 		$data= Array();

 		while ($reg=$rspta->fetch_object()){


 			$data[]=array(
					
       			"0"=>$reg->pagina,
				"1"=>$reg->fecha,
				"2"=>$reg->hora,
				"3"=>$reg->ip,
				"4"=>$reg->pais,
				"5"=>$reg->ciudad,
				"6"=>$reg->zona_horaria,
				"7"=>$reg->red_origen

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
