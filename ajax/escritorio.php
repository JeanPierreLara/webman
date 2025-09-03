<?php
require_once "../modelos/Escritorio.php";

$escritorio=new Escritorio();

$fecha_inicio=isset($_POST['fecha_inicio'])? limpiarCadena($_POST['fecha_inicio']):"";
$fecha_fin=isset($_POST['fecha_fin'])? limpiarCadena($_POST['fecha_fin']):"";


//$codigoAlumno=isset($_POST["codigoAlumno"])? limpiarCadena($_POST["codigoAlumno"]):"";

switch ($_GET["op"]){
	case 'cantidad_visitas':

			$rspta=$escritorio->cantidad_visitas($fecha_inicio,$fecha_fin);
			echo json_encode($rspta);

	break;

	case 'cantidad_contactos':

			$rspta=$escritorio->cantidad_contactos($fecha_inicio,$fecha_fin);
			echo json_encode($rspta);

	break;


	case 'paginas_vistas':

			$rspta=$escritorio->paginas_vistas($fecha_inicio,$fecha_fin);
			echo json_encode($rspta);

	break;

	case 'cantidad_alumnos_inscritos':

			$rspta=$escritorio->cantidad_alumnos_inscritos($fecha_inicio,$fecha_fin);
			echo json_encode($rspta);

	break;

	case 'paises_visitantes':

			$rspta=$escritorio->paises_visitantes($fecha_inicio,$fecha_fin);
			$data=Array();
			while($reg=$rspta->fetch_object()){
				$data[]=array(
					"0"=>$reg->pais,
					"1"=>$reg->cantidad
				);

			}
			echo json_encode($data);

	break;


	case 'ciudades_visitantes':

			$rspta=$escritorio->ciudades_visitantes($fecha_inicio,$fecha_fin);
			$data=Array();
			while($reg=$rspta->fetch_object()){
				$data[]=array(
					"0"=>$reg->ciudad,
					"1"=>$reg->cantidad
				);

			}
			echo json_encode($data);

	break;


	case 'porcentaje_interesados':

			$rspta=$escritorio->porcentaje_interesados($fecha_inicio,$fecha_fin);
			echo json_encode($rspta);

	break;


	case 'visitas_fecha':

			$rspta=$escritorio->visitas_fecha($fecha_inicio,$fecha_fin);
			echo json_encode($rspta);

	break;


	case 'paginas_visitadas':

			$rspta=$escritorio->paginas_visitadas($fecha_inicio,$fecha_fin);
			$data=Array();
			while($reg=$rspta->fetch_object()){
				$data[]=array(
					"0"=>$reg->pagina,
					"1"=>$reg->visitas
				);

			}
			echo json_encode($data);

	break;


	case 'listar':
		$rspta=$escritorio->listar();
 		//Vamos a declarar un array
 		$data= Array();

 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(

				"0"=>$reg->nombre,
 				"1"=>$reg->$apellido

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
