<?php
require "../config/Conexion.php";

class Galeria
{
  public function __construct(){}

  public function registrar($name,$path,$url,$type,$mime,$size,$thumb_url){
    $name = limpiarCadena($name);
    $path = limpiarCadena($path);
    $url  = limpiarCadena($url);
    $type = limpiarCadena($type);
    $mime = limpiarCadena($mime);
    $thumb = $thumb_url ? limpiarCadena($thumb_url) : null;

    $sql = "INSERT INTO gallery (name, path, url, type, mime, size_bytes, thumb_url)
            VALUES ('$name', '$path', '$url', '$type', '$mime', $size, ".($thumb ? "'$thumb'" : "NULL").")";
    return ejecutarConsulta($sql);
  }

  public function listar(){
    $sql="SELECT galleryId, name, path, url, type, mime, size_bytes, thumb_url FROM gallery ORDER BY galleryId DESC";
    return ejecutarConsulta($sql);
  }

  public function eliminar($id){
    $sql="DELETE FROM gallery WHERE galleryId='$id'";
    return ejecutarConsulta($sql);
  }

  public function cambiarNombre($galleryId,$fileName){
    $sql="UPDATE gallery SET name='$fileName' WHERE galleryId='$galleryId'";
    return ejecutarConsulta($sql);
  }
}
