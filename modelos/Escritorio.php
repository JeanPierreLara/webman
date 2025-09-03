<?php

require "../config/Conexion.php";


Class Escritorio{


    public function __construct(){

    }


    public function cantidad_visitas($fecha_ini,$fecha_fin,$origen,$hora_ini,$hora_fin){

       $sql='';
       if($origen==''){
          $sql="SELECT count(*) as cantidad from visitas  where pagina!='' AND (fecha BETWEEN '$fecha_ini' AND '$fecha_fin') AND (hora BETWEEN '$hora_ini' AND '$hora_fin')";
       }else{
         $sql="SELECT count(*) as cantidad from visitas  where pagina!='' AND red_origen='$origen' AND (fecha BETWEEN '$fecha_ini' AND '$fecha_fin') AND (hora BETWEEN '$hora_ini' AND '$hora_fin')";
       }
       return ejecutarConsultaSimpleFila($sql);
    }


    public function cantidad_contactos($fecha_ini,$fecha_fin){


        $sql="SELECT count(*) as cantidad from contacto";
        return ejecutarConsultaSimpleFila($sql);
    }


    public function paginas_vistas($fecha_ini,$fecha_fin){

        $sql="SELECT count(*) as vistas from (SELECT pagina from visitas where fecha BETWEEN '$fecha_ini' AND '$fecha_fin' group by pagina) as x";
        return ejecutarConsultaSimpleFila($sql);
    }

    

    public function porcentaje_interesados($fecha_ini,$fecha_fin){

        $sql="SELECT ((convert((select count(*) from contacto where fechaRegistro BETWEEN '$fecha_ini' AND '$fecha_fin')*100,INT)
        ) / CONVERT((select count(*)  from visitas where fecha BETWEEN '$fecha_ini' AND '$fecha_fin'),INT)) AS interesados";
        return ejecutarConsultaSimpleFila($sql);
    }


    public function visitas_fecha($fecha_ini,$fecha_fin,$origen,$hora_ini,$hora_fin){

       $sql='';
       if($origen==''){
           $sql="SELECT concat(day(fecha),'-',month(fecha)) as fecha,count(pagina) as visitas from visitas where fecha BETWEEN '$fecha_ini' AND '$fecha_fin' AND (hora BETWEEN '$hora_ini' AND '$hora_fin') order by fecha desc limit 10";
       }else{
          $sql="SELECT concat(day(fecha),'-',month(fecha)) as fecha,count(pagina) as visitas from visitas where fecha BETWEEN '$fecha_ini' AND '$fecha_fin' AND (hora BETWEEN '$hora_ini' AND '$hora_fin') AND red_origen='$origen' order by fecha desc limit 10";
       }
       return ejecutarConsulta($sql);


       
    }

    public function paginas_visitadas($fecha_ini,$fecha_fin,$origen,$hora_ini,$hora_fin){

       $sql='';
       if($origen==''){
          $sql="SELECT pagina,count(pagina) as visitas from visitas where fecha BETWEEN '$fecha_ini' AND '$fecha_fin' AND (hora BETWEEN '$hora_ini' AND '$hora_fin') group by pagina limit 0,9 ";
       }else{
         $sql="SELECT pagina,count(pagina) as visitas from visitas where fecha BETWEEN '$fecha_ini' AND '$fecha_fin' AND (hora BETWEEN '$hora_ini' AND '$hora_fin') AND red_origen='$origen' group by pagina limit 0,9 ";
       }
       return ejecutarConsulta($sql);
    }

    public function paises_visitantes($fecha_ini,$fecha_fin,$origen,$hora_ini,$hora_fin){

       $sql='';
       if($origen==''){
          $sql="SELECT pais as pais, count(pais) as cantidad from visitas where fecha BETWEEN '$fecha_ini' AND '$fecha_fin' AND (hora BETWEEN '$hora_ini' AND '$hora_fin') group by pais order by cantidad desc limit 0,9";
       }else{
         $sql="SELECT pais as pais, count(pais) as cantidad from visitas where fecha BETWEEN '$fecha_ini' AND '$fecha_fin' AND (hora BETWEEN '$hora_ini' AND '$hora_fin') AND red_origen='$origen' group by pais order by cantidad desc limit 0,9";
       }
       return ejecutarConsulta($sql);
    }


    public function cantidad_alumnos_inscritos($fecha_ini,$fecha_fin){

        $sql="SELECT count(*) as cantidad from inscripcion where fecha BETWEEN '$fecha_ini' AND '$fecha_fin'";
        return ejecutarConsultaSimpleFila($sql);
    }


    public function ciudades_visitantes($fecha_ini,$fecha_fin,$origen,$hora_ini,$hora_fin){

       $sql='';
       if($origen==''){
          $sql="SELECT (CASE ciudad WHEN '' THEN 'Otras' ELSE concat(ciudad,'-',pais) END) as ciudad, count(ciudad) as cantidad from visitas where fecha BETWEEN '$fecha_ini' AND '$fecha_fin' AND (hora BETWEEN '$hora_ini' AND '$hora_fin') group by ciudad order by cantidad desc limit 0,9";
       }else{
         $sql="SELECT (CASE ciudad WHEN '' THEN 'Otras' ELSE concat(ciudad,'-',pais) END) as ciudad, count(ciudad) as cantidad from visitas where fecha BETWEEN '$fecha_ini' AND '$fecha_fin' AND (hora BETWEEN '$hora_ini' AND '$hora_fin')  AND red_origen='$origen' group by ciudad order by cantidad desc limit 0,9";
       }
       return ejecutarConsulta($sql);

      
    }

}


?>