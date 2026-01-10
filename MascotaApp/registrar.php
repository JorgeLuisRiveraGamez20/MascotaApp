<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar</title>
    <link rel="stylesheet" href="styles_registrar.css?v=2">
    <link rel="icon" type="image/png" href="img/logo.png">
</head>
<body>
    <h2>Formulario de Registro</h2>
    <form class="formulario" action="datos_registrar.php" method="POST">
        <input class="input-nombre" type="text" name="nombre" placeholder="Nombre"><br><br>

        <input class="input-correo" type="email" name="correo" placeholder="Correo"><br><br>

        <input class="input-contraseña" type="password" name="contraseña" placeholder="Contraseña"><br><br>

        <button class="btn-enviar" type="submit">Registrarse</button>

        <p>¿Ya tienes cuenta? <a href="iniciar_sesion.php">Inicia sesión aquí</a></p>
    </form>

    <script src="validar.js"></script>
</body>
</html>
