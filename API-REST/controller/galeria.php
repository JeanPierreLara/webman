<?php
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: X-Requested-With, Content-Type, Accept, Origin");

require_once "../config/global.php";
require_once "../model/Galeria.php";

$galeria = new Galeria();

$galleryId = isset($_POST["galleryId"]) ? limpiarCadena($_POST["galleryId"]) : "";
$fileName  = isset($_POST["fileName"])  ? limpiarCadena($_POST["fileName"])  : "";
$type      = isset($_POST["type"])      ? limpiarCadena($_POST["type"])      : "image";
$thumbData = isset($_POST["thumbData"]) ? $_POST["thumbData"] : null;

$op = isset($_GET['op']) ? $_GET['op'] : '';

switch ($op) {

  case 'registrar':
    if (!isset($_FILES['file']) || !is_uploaded_file($_FILES['file']['tmp_name'])) {
      echo "Archivo no recibido"; exit;
    }

    $original  = $_FILES["file"]["name"];
    $ext       = strtolower(pathinfo($original, PATHINFO_EXTENSION));
    $mime      = $_FILES["file"]["type"];
    $size      = (int)$_FILES["file"]["size"];

    if ($fileName === '') $fileName = pathinfo($original, PATHINFO_FILENAME);
    $safe = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $fileName);

    if ($type === 'video') {
      if ($size > 10 * 1024 * 1024) { echo "El video supera 10MB"; exit; }

      $filenameFinal = $safe . '.' . $ext;
      $videoDir = "../../assets/videos/";
      if (!is_dir($videoDir)) { @mkdir($videoDir, 0775, true); }
      move_uploaded_file($_FILES["file"]["tmp_name"], $videoDir . $filenameFinal);

      $publicUrl = BASE_URL . "/assets/videos/" . $filenameFinal;

      $thumbUrl = null;
      if (!empty($thumbData) && strpos($thumbData,'base64,') !== false) {
        $thumbDir = "../../assets/thumbs/";
        if (!is_dir($thumbDir)) { @mkdir($thumbDir, 0775, true); }
        $thumbName = $safe . ".jpg";
        $binary = base64_decode(explode(',', $thumbData, 2)[1]);
        file_put_contents($thumbDir . $thumbName, $binary);
        $thumbUrl = BASE_URL . "/assets/thumbs/" . $thumbName;
      }

      $ok = $galeria->registrar($filenameFinal, "assets/videos/", $publicUrl, "video", $mime, $size, $thumbUrl);
      echo $ok ? "true" : "false";
      exit;
    }

    $filenameFinal = $safe . '.' . $ext;
    $imgDir = "../../assets/galeria/";
    if (!is_dir($imgDir)) { @mkdir($imgDir, 0775, true); }
    move_uploaded_file($_FILES["file"]["tmp_name"], $imgDir . $filenameFinal);

    $publicUrl = BASE_URL . "/assets/galeria/" . $filenameFinal;
    $ok = $galeria->registrar($filenameFinal, "assets/galeria/", $publicUrl, "image", $mime, $size, null);
    echo $ok ? "true" : "false";
    exit;

  case 'listar':
    header('Content-Type: application/json; charset=utf-8');
    $rs = $galeria->listar();
    $out = [];
    while ($reg = $rs->fetch_object()) {
      $out[] = [$reg->galleryId, $reg->name, $reg->path, $reg->url, $reg->type, $reg->thumb_url];
    }
    echo json_encode($out);
    exit;

  case 'eliminar':
    $fileNameExtension = $_POST["fileNameExtension"] ?? '';
    $type = $_POST["type"] ?? 'image';

    if ($type === 'video') {
      @unlink("../../assets/videos/".$fileNameExtension);
      $safeBase = preg_replace('/\.[^.]+$/', '', $fileNameExtension);
      @unlink("../../assets/thumbs/".$safeBase.".jpg");
    } else {
      @unlink("../../assets/galeria/".$fileNameExtension);
    }
    $ok = $galeria->eliminar($galleryId);
    echo $ok ? "true" : "false";
    exit;

  case 'cambiarNombre':
    $ok = $galeria->cambiarNombre($galleryId,$fileName);
    echo $ok ? "true" : "false";
    exit;

  default:
    http_response_code(400);
    echo "op inválida";
    exit;
}
