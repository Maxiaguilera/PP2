<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "coop_sistema";

$conexion = new mysqli($host, $user, $pass, $db);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Configurar el conjunto de caracteres a UTF-8
$conexion->set_charset("utf8");
?>