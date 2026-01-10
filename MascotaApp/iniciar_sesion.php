<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión</title>
    <link rel="stylesheet" href="styles_iniciar_sesion.css">
    <link rel="icon" type="image/png" href="img/logo.png">
</head>
<body>
    <h2>Iniciar Sesión</h2>
    <form action="datos_iniciar_sesion.php" method="POST">
        <input class="input-correo" type="email" name="correo" required placeholder="Correo"><br><br>

        <input class="input-contraseña" type="password" name="contraseña" required placeholder="Contraseña"><br><br>

        <button class="btn-enviar" type="submit">Entrar</button>
        
        <p>¿No tienes cuenta? <a href="registrar.php">Regístrate aquí</a></p>
    </form>

</body>
</html>