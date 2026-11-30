<?php

session_start();

require "conexion.php";

$email = $_POST["email"] ?? "";
$password = $_POST["password"] ?? "";

$sql = "SELECT id, nombre, password
        FROM usuarios
        WHERE email = ? AND status = 1";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param($stmt, "s", $email);

mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

$usuario = mysqli_fetch_assoc($resultado);

if ($usuario && password_verify($password, $usuario["password"])) {

    session_regenerate_id(true);

    $_SESSION["id"] = $usuario["id"];
    $_SESSION["nombre"] = $usuario["nombre"];

    header("Location: dashboard.php");
    exit();

} else {

    echo "Correo o contraseña incorrectos.";

}

mysqli_close($conexion);

?>