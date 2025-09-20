<?php
$host = "localhost";
$user = "root";    // usuario de MySQL
$pass = "1234";        // clave sqlWorkbech
$db   = "appjapon"; // nombre de tu base de datos
$port = 3310; // Puerto por defecto de MySQL
$conn = new mysqli($host, $user, $pass, $db,$port);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
