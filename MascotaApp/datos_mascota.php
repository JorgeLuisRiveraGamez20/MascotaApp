<?php
session_start();
include('conexion.php');

$nombre = $_POST["nombre"];
$especie = $_POST["especie"];
$edad = $_POST["edad"];
$peso = $_POST["peso"];
$id_usuario = $_SESSION["id_usuario"]; 

$sql = $conexion->prepare("INSERT INTO datos_mascota (nombre, especie, edad, peso, id_usuario) VALUES (?, ?, ?, ?, ?)");
$sql->bind_param("ssidi", $nombre, $especie, $edad, $peso, $id_usuario);

if ($sql->execute()) {
    echo "<script>
            alert('Datos guardados con éxito');
            window.location.href = 'index.php';
          </script>";
} else {
    echo "<script>
            alert('Ocurrió un error al guardar los datos');
            window.location.href = 'index.php';
          </script>";
}

$sql->close();
$conexion->close();
