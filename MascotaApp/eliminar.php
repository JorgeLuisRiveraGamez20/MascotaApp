<?php
include('conexion.php');

$id = $_GET["id"];

$sql = $conexion->prepare("DELETE FROM datos_mascota WHERE id = ?");
$sql->bind_param("i", $id);
$sql->execute();

$sql->close();

header("Location: index.php");
exit();