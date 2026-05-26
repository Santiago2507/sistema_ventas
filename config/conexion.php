<?php
$conexion = new mysqli("localhost", "phpuser", "1234", "sistema_ventas");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

echo "CONEXIÓN OK";
?>