<?php
$servidor = "localhost";
$usuario = "root";
$contraseña = "admin123";
$basededatos = "mascotaapp";

$conexion = new mysqli($servidor, $usuario, $contraseña, $basededatos);

if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
} else {
    // echo "Conexión éxitosa";
}