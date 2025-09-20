<?php
require_once 'config.php';
require_once 'utils.php';
set_cors();

$method = $_SERVER['REQUEST_METHOD'];
$id = $_GET['id'] ?? null;

switch ($method) {
  case 'GET': // listar o ver uno
    if ($id) {
      $stmt = $conn->prepare("SELECT idCategoria, nombre FROM categorias WHERE idCategoria=?");
      $stmt->bind_param("i", $id);
      $stmt->execute();
      $res = $stmt->get_result()->fetch_assoc();
      send_json($res ?: ["error" => "No encontrado"], $res ? 200 : 404);
    } else {
      $rows = $conn->query("SELECT idCategoria, nombre FROM categorias ORDER BY idCategoria DESC")
                   ->fetch_all(MYSQLI_ASSOC);
      send_json($rows);
    }
    break;

  case 'POST': // crear
    $data = json_decode(file_get_contents('php://input'), true);
    if (!isset($data['nombre']) || $data['nombre'] === '') {
      send_json(["error" => "'nombre' es obligatorio"], 422);
    }
    $stmt = $conn->prepare("INSERT INTO categorias(nombre) VALUES(?)");
    $stmt->bind_param("s", $data['nombre']);
    $ok = $stmt->execute();
    send_json($ok ? ["id" => $conn->insert_id, "nombre" => $data['nombre']] : ["error" => $conn->error], $ok ? 201 : 400);
    break;

  case 'PUT': // editar
    if (!$id) send_json(["error" => "Falta id"], 400);
    $data = json_decode(file_get_contents('php://input'), true);
    if (!isset($data['nombre']) || $data['nombre'] === '') {
      send_json(["error" => "'nombre' es obligatorio"], 422);
    }
    $stmt = $conn->prepare("UPDATE categorias SET nombre=? WHERE idCategoria=?");
    $stmt->bind_param("si", $data['nombre'], $id);
    $ok = $stmt->execute();
    send_json($ok ? ["ok" => true] : ["error" => $conn->error], $ok ? 200 : 400);
    break;

  case 'DELETE': // eliminar
    if (!$id) send_json(["error" => "Falta id"], 400);
    $stmt = $conn->prepare("DELETE FROM categorias WHERE idCategoria=?");
    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();
    send_json($ok ? ["ok" => true] : ["error" => $conn->error], $ok ? 200 : 400);
    break;
}
