<?php
session_start();
include('conexion.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $nombre = $_POST["nombre"];
    $especie = $_POST["especie"];
    $edad = $_POST["edad"];
    $peso = $_POST["peso"];
    $id_usuario = $_SESSION["id_usuario"];

    $sql = "UPDATE datos_mascota SET nombre = ?, especie = ?, edad = ?, peso = ? WHERE id = ? AND id_usuario = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ssiiii", $nombre, $especie, $edad, $peso, $id, $id_usuario);
    $stmt->execute();

    header("Location: index.php");
    exit();
}

$id = $_GET["id"];
$id_usuario = $_SESSION["id_usuario"];
$resultado = $conexion->prepare("SELECT * FROM datos_mascota WHERE id = ? AND id_usuario = ?");
$resultado->bind_param("ii", $id, $id_usuario);
$resultado->execute();
$fila = $resultado->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Editar Mascota</title>
    <link rel="stylesheet" href="styles_editar.css">
    <link rel="icon" type="image/png" href="img/logo.png">
</head>
<body>
    <nav>
        <div class="contenedor-bienvenido">
            <h2 class="usuario">Bienvenido <?php echo $_SESSION["nombre"] ?> </h2>
        </div>
        <div class="contenedor-ajustes">
            <h2 class="ajustes"><a class="ajustes" href="index.php">Inicio</a></h2>
        </div>
    </nav>

    <form method="POST" action="editar.php">
        <input type="hidden" name="id" value="<?= $fila['id'] ?>">
        <input class="nombre" type="text" name="nombre" value="<?= $fila['nombre'] ?>">
        <input class="especie" type="text" name="especie" value="<?= $fila['especie'] ?>">
        <input class="edad" type="number" name="edad" value="<?= $fila['edad'] ?>">
        <input class="peso" type="number" name="peso" value="<?= $fila['peso'] ?>">
        <button class="btnGuardar" type="submit">Guardar</button>
    </form>

    <script src="datos.js"></script>
</body>
</html>
