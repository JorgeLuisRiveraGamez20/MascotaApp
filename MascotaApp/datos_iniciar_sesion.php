<?php
session_start();
include('conexion.php');

$correo = $_POST["correo"];
$contrasena = $_POST["contraseña"];

$sql = "SELECT * FROM registro WHERE correo = ?";
$ver = $conexion->prepare($sql);
$ver->bind_param("s", $correo);
$ver->execute();
$resultado = $ver->get_result();

if ($resultado->num_rows === 1) {
    $usuario = $resultado->fetch_assoc();

    if (password_verify($contrasena, $usuario["contraseña"])) {
        $_SESSION["id_usuario"] = $usuario["id_usuario"];
        $_SESSION["nombre"] = $usuario["nombre"];
        $_SESSION["correo"] = $usuario["correo"];

        header("Location: index.php");
        exit();
    } else {
        echo "<script>
                alert('Contraseña incorrecta');
                window.location.href = 'iniciar_sesion.php';
              </script>";
    }
} else {
    echo "<script>
            alert('Correo no registrado');
            window.location.href = 'iniciar_sesion.php';
          </script>";
}

$ver->close();
$conexion->close();
