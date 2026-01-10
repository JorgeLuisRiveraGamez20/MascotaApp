<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" type="image/png" href="img/logo.png">
</head>
<body>
    <nav>
        <div class="contenedor-bienvenido">
            <h2 class="usuario">Bienvenido <?php echo $_SESSION["nombre"] ?> </h2>
        </div>
        <div class="contenedor-ajustes">
            <h2 class="ajustes"><a class="ajustes" href="ajustes.php">Ajustes</a></h2>
        </div>
    </nav>

    <div class="contenedor-input-datos">
        <h1 class="titulo">Datos de los Animales</h1>
        <form action="datos_mascota.php" method="POST">
            <input class="nombre" type="text" placeholder="Nombre" name="nombre" required>
            <input class="especie" type="text" placeholder="Especie" name="especie" required>
            <input class="edad" type="number" placeholder="Edad" name="edad" required>
            <input class="peso" type="number" placeholder="Peso" name="peso" required>
            <button class="btn-guardar-datos" type="submit">Guardar</button>
        </form>

        <div>
            <?php include('leer_datos.php'); ?>
        </div>
    </div>

    <script> scr="datos.js"</script>
</body>
</html>