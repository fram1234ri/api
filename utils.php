<?php
// utils.php
function set_cors() {
  header("Access-Control-Allow-Origin: *");
  header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
  header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
  if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }
}
function send_json($data, $code=200){ http_response_code($code); header("Content-Type: application/json"); echo json_encode($data); exit; }

function save_uploaded_image($field='imagen'){
  if(!isset($_FILES[$field]) || $_FILES[$field]['error']!==UPLOAD_ERR_OK){ return null; }
  $ext = pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION);
  $fname = uniqid('prod_').'.'.strtolower($ext);
  $dest = __DIR__."/uploads/$fname";
  if(!is_dir(__DIR__."/uploads")) mkdir(__DIR__."/uploads", 0777, true);
  if(move_uploaded_file($_FILES[$field]['tmp_name'],$dest)){
    // devuelve URL relativa
    return "uploads/$fname";
  }
  return null;
}
