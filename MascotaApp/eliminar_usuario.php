<?php
include('conexion.php');

$id = $_GET["id"];

$sql = $conexion->prepare("DELETE FROM registro WHERE id_usuario = ?");
$sql->bind_param("i", $id);
$sql->execute();

$sql->close();

header("Location: registrar.php");
exit();