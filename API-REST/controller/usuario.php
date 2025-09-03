<?php

session_start();

header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: X-Requested-With, Content-Type, Accept, Origin");

require_once "../model/Usuario.php";

$usuario=new Usuario();


$codigo=isset($_POST["codigo"])? limpiarCadena($_POST["codigo"]):"";
$idusuario=isset($_POST["idusuario"])? limpiarCadena($_POST["idusuario"]):"";
$nombres=isset($_POST['nombres'])? limpiarCadena($_POST['nombres']): "" ;
$apellidos=isset($_POST["apellidos"])? limpiarCadena($_POST["apellidos"]):"";
$correo=isset($_POST["correo"])? limpiarCadena($_POST["correo"]):"";
$pass=isset($_POST["pass"])? limpiarCadena($_POST["pass"]):"";


switch ($_GET["op"]){

	case 'registrar':

		if(empty($idusuario)){ // si el id  esta vacio guardamos
			$rspta=$usuario->registrar($codigo,$nombres,$apellidos,$correo,$pass);
			echo $rspta ? "true":"false";
			//echo $nombre.','.$apellidos.','.$correo;
		
		}else{ // actualizamos
			$rspta=$usuario->editar($idusuario,$codigo,$nombres,$apellidos,$correo,$pass);
			echo $rspta ? "true":"false";
		}
		
	break;


	case 'buscar':
		$rspta=$usuario->buscar($idusuario);
		echo json_encode($rspta);
		//echo $nombre.','.$apellidos.','.$correo;
	break;

	case 'eliminar':
		$rspta=$usuario->eliminar($idusuario);
		echo $rspta ? "true":"false";
		//echo $nombre.','.$apellidos.','.$correo;
	break;


	case 'listar':
		$rspta=$usuario->listar();
		$data=Array();
		while ($reg=$rspta->fetch_object()) {//selecciona registro a registro remplaza rs.next() en java.
			$data[]=array(
				"0"=>'<button class="btn btn-success" type="button" onclick="buscar(\''.$reg->userId.'\');" style="width:45px;margin:0px 5px 0px 5px;"><i class="fas fa-edit"></i></button>'.
				'<button type="button" onclick="eliminar(\''.$reg->userId.'\');" class="btn btn-danger" style="width:45px;margin:0px 5px 0px 5px;"><i class="fas fa-trash-alt"></i></button>',
				 "1"=>$reg->userLogin,
				 "2"=>strtoupper($reg->firstName),
				 "3"=>strtoupper($reg->lastName),
				 "4"=>$reg->email
				
			);
		}$results = array(
			"sEcho"=>1, //Informaci贸n para el datatables
			"iTotalRecords"=>count($data), //enviamos el total registros al datatable
			"iTotalDisplayRecords"=>count($data), //enviamos el total registros a visualizar
			"aaData"=>$data);

		echo json_encode($results);
		
	break;

	case 'login':
		$rspta=$usuario->login($codigo,$pass);
		$fetch=$rspta->fetch_object();

		if(isset($fetch)){
			$_SESSION['userId']=$fetch->userId;
			$_SESSION['nombres']=$fetch->firstName.' '.$fetch->lastName;
		}

		if($rspta!=null){
		    
			echo 'https://qubit.imbamanager.com/views/escritorio.php?date_ini=2019-03-13&date_fin='.strftime("%Y-%m-%d",time()).'&origen=&hora_ini=00:00&hora_fin=23:59';			

		}else{
			echo 'false';
		}
		//echo $nombre.','.$apellidos.','.$correo;
	break;

	case 'salir':
		//limpiamos las variables de sesion
		session_unset();
		//destruyemos la sesion
		session_destroy();
		//redireccionamos al login
		header("Location: https://qubit.imbamanager.com/");
	break;

}
?>
