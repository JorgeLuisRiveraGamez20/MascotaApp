<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include('conexion.php');
$id_usuario = $_SESSION['id_usuario'];


$sql = "SELECT * FROM datos_mascota WHERE id_usuario = ?";
$ver = $conexion->prepare($sql);
$ver->bind_param("i", $id_usuario);
$ver->execute();
$resultado = $ver->get_result();

if ($resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        echo '<link rel="stylesheet" href="styles_leer_datos.css?v=1">';
        echo '<link rel="icon" type="image/png" href="img/logo.png">';
        echo "<link rel='icon' type='image/png' href=''>";
        echo "<div class='datos'>";
        echo    '<div class="contenedor-datos">';
        echo        "<p class='nombre2'>Nombre: " . $fila["nombre"] . "</p>";
        echo        "<p class='especie2'>Especie: " . $fila["especie"] . "</p>";
        echo        "<p class='edad2'>Edad: " . $fila["edad"] . "</p>";
        echo        "<p class='peso2'>Peso: " . $fila["peso"] . "</p>";
        echo    "</div>";
        echo    '<div class="contenedor-acciones">';
        echo        "<a class='btn-editar' href='editar.php?id=" . $fila["id"] . "'><button class='btn-editar2'>Editar</button></a> ";
        echo        "<a class='btn-eliminar' href='eliminar.php?id=" . $fila["id"] . "' onclick=\"return confirm('¿Estás seguro de que deseas eliminar este datos de tu mascota?');\"><button class='btn-eliminar2'>Eliminar</button></a>";
        echo    "</div>";
        echo "</div>";
    }
} else {
    echo '<link rel="stylesheet" href="styles_leer_datos.css?v=2">';
    echo "<p class='sin-datos'>No se encontraron registros.</p>";
}

$conexion->close();