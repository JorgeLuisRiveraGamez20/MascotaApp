<?php
include('conexion.php');
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];
    $contrasena = $_POST["contrasena"];

    $verificar = $conexion->query("SELECT * FROM registro WHERE correo = '$correo' AND id_usuario != '$id'");

    if ($verificar->num_rows > 0) {
        echo "<script>
                alert('Error: El correo ya está registrado por otro usuario.'); 
                window.location.href='editar_usuario.php?id=$id';
             </script>";
        exit();
    }

    $conexion->query("UPDATE registro SET nombre = '$nombre', correo = '$correo', contraseña = '$contrasena' WHERE id_usuario = '$id'");

    $_SESSION["nombre"] = $nombre;
    header("Location: ajustes.php");
    exit(); 
}

$id = $_GET["id"];
$res = $conexion->query("SELECT * FROM registro WHERE id_usuario = $id");
$fila = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="styles_editar_usuario.css?v=2">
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

    <form method="POST" action="editar_usuario.php">
        <input type="hidden" name="id" value="<?= $fila['id_usuario'] ?>">
        <input class="nombre" type="text" name="nombre" value="<?= $fila['nombre'] ?>">
        <input class="correo" type="email" name="correo" value="<?= $fila['correo'] ?>">
        <input class="contrasena" type="password" name="contrasena" value="<?= $fila['contraseña'] ?>">
        <a href="ajustes.php"><button class="btnCancelar" type="submit">Cancelar</button></a>
        <button class="btnGuardar" type="submit">Guardar</button>
    </form>

    <script src="editar.js"></script>
</body>
</html>
