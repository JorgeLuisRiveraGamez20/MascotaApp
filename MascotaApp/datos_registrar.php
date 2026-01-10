<?php
include('conexion.php');

$nombre = $_POST["nombre"];
$correo = $_POST["correo"];
$contrasena = $_POST["contraseña"];

$contrasena_encriptada = password_hash($contrasena, PASSWORD_DEFAULT);

$ver = $conexion->prepare("SELECT * FROM registro WHERE correo = ?");
$ver->bind_param("s", $correo);
$ver->execute();
$ver->store_result();

if ($ver->num_rows > 0) {
    echo "<script>
            alert('Usuario ya existe, intente con uno nuevo');
            window.location.href = 'registrar.php';
          </script>";
} else {
    $sql = "INSERT INTO registro (nombre, correo, contraseña) VALUES (?, ?, ?)";
    $ver = $conexion->prepare($sql);
    $ver->bind_param("sss", $nombre, $correo, $contrasena_encriptada);

    if ($ver->execute()) {
        echo "<script>
                alert('Registro exitoso, puedes iniciar sesión');
                window.location.href = 'iniciar_sesion.php';
              </script>";
    } else {
        echo "<script>
                alert('Ocurrió un error: " . $conexion->error . "');
                window.location.href = 'registrar.php';
              </script>";
    }
}

$sql->close();
$conexion->close();