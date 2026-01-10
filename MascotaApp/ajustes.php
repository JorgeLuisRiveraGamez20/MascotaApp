<?php
session_start(); 
include('conexion.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajustes MascotaApp</title>
    <link rel="stylesheet" href="styles_ajustes.css">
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

<?php
$id = $_SESSION["id_usuario"]; 

$sql = "SELECT * FROM registro WHERE id_usuario = $id";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        echo '<link rel="stylesheet" href="styles_ajustes.css?v=2">';
        echo'<div class="contenedor-datos">';
        echo    "<p class='nombre'>Nombre: " . $fila["nombre"] . "</p>";
        echo    "<p class='correo'>Correo: " . $fila["correo"] . "</p>";
        echo    "<p class='contraseña'>Contraseña: " . $fila["contraseña"] . "</p>";
        echo    "<a href='editar_usuario.php?id=" . $fila["id_usuario"] . "'><button class='btn-editar'>Editar datos</button></a> ";
        echo    "<a href='eliminar_usuario.php?id=" . $fila["id_usuario"] . "' onclick=\"return confirm('¿Estás seguro de que deseas eliminar tú cuenta?');\"><button class='btn-eliminar'>Eliminar cuenta</button></a>";
        echo    "<a href='cerrar_sesion.php'><button class='btn-cerrar-sesion'>Cerrar sesión</button></a>";
        echo "</div>";
    }
}

$conexion->close();
?>
</body>
</html>
