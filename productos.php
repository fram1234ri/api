<?php
require_once 'config.php';
require_once 'utils.php';
set_cors();

$method = $_SERVER['REQUEST_METHOD'];
$id = $_GET['id'] ?? null;

if ($method === 'POST' && isset($_POST['multipart'])) { // crear con imagen (multipart/form-data)
  $nombre = $_POST['nombre'] ?? '';
  $desc   = $_POST['descripcion'] ?? '';
  $precio = $_POST['precio'] ?? '';
  $idCat  = $_POST['idCategoria'] ?? '';
  if($nombre===''||$precio===''||$idCat===''){ send_json(["error"=>"nombre, precio, idCategoria obligatorios"],422); }
  $img = save_uploaded_image('imagen');
  $stmt = $conn->prepare("INSERT INTO productos(nombre, descripcion, precio, idCategoria, imagen) VALUES(?,?,?,?,?)");
  $stmt->bind_param("ssdis",$nombre,$desc,$precio,$idCat,$img);
  $ok=$stmt->execute();
  send_json($ok?["id"=>$conn->insert_id]:["error"=>$conn->error], $ok?201:400);
  exit;
}

switch ($method) {
  case 'GET': // listar / ver
    if ($id) {
      $stmt=$conn->prepare("SELECT p.idProductos id, p.nombre, p.descripcion, p.precio, p.imagen, c.idCategoria, c.nombre as categoria
                            FROM productos p LEFT JOIN categorias c ON p.idCategoria=c.idCategoria
                            WHERE p.idProductos=?");
      $stmt->bind_param("i",$id);
      $stmt->execute(); $res=$stmt->get_result()->fetch_assoc();
      send_json($res ?: ["error"=>"No encontrado"], $res?200:404);
    } else {
      $idCat = $_GET['idCategoria'] ?? null;
      $search = $_GET['search'] ?? null;
      $page = isset($_GET['page']) ? max(1,intval($_GET['page'])) : 1;
      $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;
      $offset = ($page-1)*$limit;

      $q = "SELECT p.idProductos id, p.nombre, p.descripcion, p.precio, p.imagen, c.nombre as categoria, c.idCategoria
            FROM productos p LEFT JOIN categorias c ON p.idCategoria=c.idCategoria WHERE 1=1";

      if ($idCat) $q .= " AND p.idCategoria=".intval($idCat);
      if ($search) $q .= " AND p.nombre LIKE '%".$conn->real_escape_string($search)."%'";

      $q .= " ORDER BY p.idProductos DESC LIMIT $offset,$limit";

      $rows = $conn->query($q)->fetch_all(MYSQLI_ASSOC);
      send_json($rows);
    }
    break;

  case 'POST': // crear (JSON)
    $data = json_decode(file_get_contents('php://input'), true);
    foreach (['nombre','precio','idCategoria'] as $f)
      if(!isset($data[$f]) || $data[$f]==='') send_json(["error"=>"$f es obligatorio"],422);
    $stmt = $conn->prepare("INSERT INTO productos(nombre, descripcion, precio, idCategoria) VALUES(?,?,?,?)");
    $stmt->bind_param("ssdi",$data['nombre'],$data['descripcion'],$data['precio'],$data['idCategoria']);
    $ok=$stmt->execute();
    send_json($ok?["id"=>$conn->insert_id]:["error"=>$conn->error], $ok?201:400);
    break;

  case 'PUT': // editar (JSON)
    if(!$id) send_json(["error"=>"Falta id"],400);
    $data = json_decode(file_get_contents('php://input'), true);
    $stmt = $conn->prepare("UPDATE productos SET nombre=?, descripcion=?, precio=?, idCategoria=? WHERE idProductos=?");
    $stmt->bind_param("ssdii",$data['nombre'],$data['descripcion'],$data['precio'],$data['idCategoria'],$id);
    $ok=$stmt->execute();
    send_json($ok?["ok"=>true]:["error"=>$conn->error], $ok?200:400);
    break;

  case 'DELETE': // eliminar
    if(!$id) send_json(["error"=>"Falta id"],400);
    $stmt = $conn->prepare("DELETE FROM productos WHERE idProductos=?");
    $stmt->bind_param("i",$id); $ok=$stmt->execute();
    send_json($ok?["ok"=>true]:["error"=>$conn->error], $ok?200:400);
    break;
}
