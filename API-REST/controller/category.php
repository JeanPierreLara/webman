<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: X-Requested-With, Content-Type, Accept, Origin');
header('Content-Type: application/json; charset=utf-8');

require_once "../model/Category.php";
$category = new Category();

$op = isset($_GET['op']) ? $_GET['op'] : '';

switch ($op) {
  case 'listar':
    $rs = $category->listar();
    $out = [];
    while ($row = $rs->fetch_assoc()) $out[] = $row;
    echo json_encode($out);
    break;

  case 'buscar':
    $id = isset($_GET['id']) ? $_GET['id'] : 0;
    $rs = $category->buscar($id);
    echo json_encode($rs ? $rs->fetch_assoc() : null);
    break;

  default:
    echo json_encode([]);
    break;
}